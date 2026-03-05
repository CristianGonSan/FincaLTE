<?php

namespace App\Livewire\CattleRaising\Cattle\Weighings;

use App\Enums\CattleRaising\WeighingType;
use App\Models\CattleRaising\Cattle;
use App\Models\CattleRaising\Weighing;
use App\Traits\SweetAlert2\Livewire\Toast;
use Illuminate\Validation\Rules\Enum;
use Illuminate\View\View;
use Livewire\Component;

class WeighingChart extends Component
{
    use Toast;

    public int $cattleId;

    public bool $showModal = false;

    public float $weight;
    public $weighing_date;
    public WeighingType $weighing_type;
    public string $notes;



    public function mount(int $cattleId): void
    {
        $this->cattleId         = $cattleId;
        $this->weighing_date    = now()->format('Y-m-d');
    }

    public function render(): View
    {
        $chartData = $this->getChartData();
        $lastWeight = (float) end($chartData['data']);

        $birthWeight = (float) Weighing::whereCattleId($this->cattleId)
            ->whereWeighingType(WeighingType::BIRTH)
            ->first()?->weight;
        $weighingWeight = (float) Weighing::whereCattleId($this->cattleId)
            ->whereWeighingType(WeighingType::WEANING)
            ->first()?->weight;

        return view('livewire.cattle-raising.cattle.weighings.weighing-chart', [
            'weighingTypes'     => WeighingType::options(),
            'chartData'         => $chartData,
            'lastWeight'        => $lastWeight,
            'birthWeight'       => $birthWeight,
            'weighingWeight'    => $weighingWeight
        ]);
    }

    public function showForm(): void
    {
        $this->weighing_date = now()->format('Y-m-d');
        $this->weighing_type = WeighingType::CONTROL;
        $this->reset(['weight', 'notes']);

        $this->showModal = true;
    }

    public function hideForm(): void
    {
        $this->showModal = false;
    }

    public function save(): void
    {
        $validated = $this->validate([
            'weight'        => ['required', 'numeric', 'min:0', 'max:9999.999'],
            'weighing_date' => ['required', 'date'],
            'weighing_type' => ['required', new Enum(WeighingType::class)],
            'notes'         => ['nullable', 'string', 'max:500'],
        ]);

        $cattle = Cattle::findOrFail($this->cattleId, ['id']);

        $weighing_type = $validated['weighing_type'];

        $history = $cattle->weighings();

        if ($weighing_type == WeighingType::BIRTH || $weighing_type == WeighingType::WEANING) {
            $history->updateOrCreate([
                'weighing_type' => $weighing_type,
            ], $validated);
        } else {
            $history->create($validated);
        }

        $lastWeighing = $history->orderBy('weighing_date', 'desc')->first();

        $this->showModal = false;
        $this->updateChart();
        $this->toastSuccess('Pesaje agregado.');

        if ($cattle->current_weight !== $lastWeighing->weight) {
            $cattle->current_weight = $lastWeighing->weight;
            $cattle->save();
            $this->dispatch('updatedWeight', weight: $cattle->current_weight);
        }
    }

    private function getChartData(): array
    {
        $chartData = [
            'labels' => [],
            'data' => [],
        ];

        $history = Weighing::whereCattleId($this->cattleId)
            ->orderBy('weighing_date', 'desc') // Ascendente para que el gráfico tenga sentido cronológicamente
            ->limit(20)
            ->get()->reverse();

        foreach ($history as $entry) {
            $chartData['labels'][] = $entry->weighing_date->format('d/m/y'); // o el formato que necesites
            $chartData['data'][] = number_format($entry->weight, 1);
        }

        return $chartData;
    }

    private function updateChart(): void
    {
        $this->dispatch('updateWeighingChartData', newWeighingChartData: $this->getChartData());
    }
}
