<?php

namespace App\Livewire\CattleRaising\Cattle\Weighings;

use App\Enums\CattleRaising\WeighingType;
use App\Exports\Excel\ExportWeighings;
use App\Models\CattleRaising\Weighing;
use App\Traits\SweetAlert2\Livewire\Toast;
use Illuminate\Validation\Rules\Enum;
use Illuminate\View\View;

use Livewire\Component;
use Livewire\WithPagination;

use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class WeighingsManage extends Component
{
    use WithPagination;
    use Toast;

    public int $cattleId;
    public ?int $weighing_id = null;

    public bool $showModal = false;

    public float $weight;
    public WeighingType $weighing_type;
    public $weighing_date;
    public ?string $notes;



    public function mount(int $cattleId): void
    {
        $this->cattleId = $cattleId;
    }

    public function render(): View
    {
        $chartData = $this->getChartData();

        $history = Weighing::whereCattleId($this->cattleId)
            ->orderBy('weighing_date', 'desc');

        $weighings = $history->paginate();

        $birthWeight = Weighing::whereCattleId($this->cattleId)
            ->whereWeighingType(WeighingType::BIRTH)
            ->first();
        $weaningWeight = Weighing::whereCattleId($this->cattleId)
            ->whereWeighingType(WeighingType::WEANING)
            ->first();

        $lastWeight = $history->first();

        return view('livewire.cattle-raising.cattle.weighings.weighings-manage', [
            'weighingTypeOptions'   => WeighingType::options(),
            'chartData'             => $chartData,
            'weighings'             => $weighings,

            'birthWeight'           => $birthWeight,
            'weaningWeight'         => $weaningWeight,
            'lastWeight'            => $lastWeight
        ]);
    }

    public function showForm($weighing_id = null): void
    {
        if ($weighing_id == null) {
            $this->weighing_date = now()->format('Y-m-d');
            $this->weighing_type = WeighingType::CONTROL;
            $this->reset(['weight', 'notes']);
        } else {
            $weighing = Weighing::findOrFail($weighing_id);

            $this->weighing_type    = $weighing->weighing_type;
            $this->weight           = $weighing->weight;
            $this->weighing_date    = $weighing->weighing_date->format('Y-m-d');
            $this->notes            = $weighing->notes;
            $this->weighing_id      = $weighing_id;
        }

        $this->showModal = true;
    }

    public function hideForm(): void
    {
        $this->weighing_id = null;
        $this->showModal = false;
    }

    public function save(): void
    {
        if ($this->weighing_id == null) {
            $validated = $this->validate([
                'weighing_type' => ['required', new Enum(WeighingType::class)],
                'weight'        => ['required', 'numeric', 'min:0', 'max:9999.999'],
                'weighing_date' => ['required', 'date'],
                'notes'         => ['nullable', 'string', 'max:500'],
            ]);

            $validated['cattle_id'] = $this->cattleId;
            $weighing_type = $validated['weighing_type'];

            if ($weighing_type == WeighingType::BIRTH || $weighing_type == WeighingType::WEANING) {
                Weighing::updateOrCreate([
                    'cattle_id'     => $this->cattleId,
                    'weighing_type' => $weighing_type,
                ], $validated);
            } else {
                Weighing::create($validated);
            }

            $message = 'Registro agregado.';
        } else {
            $validated = $this->validate([
                'weight'        => ['required', 'numeric', 'min:0', 'max:9999.999'],
                'weighing_date' => ['required', 'date'],
                'notes'         => ['nullable', 'string', 'max:500'],
            ]);

            Weighing::findOrFail($this->weighing_id)->update($validated);
            $message = 'Registro actualizado.';
        }

        $this->updateChart();
        $this->toastSuccess($message);
        $this->hideForm();
    }

    public function delete($id): void
    {
        Weighing::findOrFail($id)->delete();
        $this->updateChart();
        $this->toastSuccess('Registro eliminado.');
    }

    private function getChartData(): array
    {
        $chartData = [
            'labels' => [],
            'data' => [],
        ];

        $history = Weighing::whereCattleId($this->cattleId)
            ->orderBy('weighing_date', 'desc')
            ->limit(50)
            ->get()->reverse();

        foreach ($history as $entry) {
            $chartData['labels'][] = $entry->weighing_date->format('d/m/y');
            $chartData['data'][] = number_format($entry->weight, 1);
        }

        return $chartData;
    }
    private function updateChart(): void
    {
        $this->dispatch('updateWeighingChartData', newWeighingChartData: $this->getChartData());
    }

    public function export(): BinaryFileResponse
    {
        $items = Weighing::whereCattleId($this->cattleId)
            ->orderByDesc('weighing_date');

        $results = $items->get();

        $export = new ExportWeighings($results);
        $now = now()->format('Y-m-d');
        return Excel::download($export, "Pesajes - $now.xlsx");
    }
}
