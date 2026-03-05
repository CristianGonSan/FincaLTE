<?php

namespace App\Livewire\CattleRaising\Cattle\Milkings;

use App\Exports\Excel\ExportMilkings;
use App\Models\CattleRaising\Milking;
use App\Traits\SweetAlert2\Livewire\Toast;
use Illuminate\View\View;

use Livewire\Component;
use Livewire\WithPagination;

use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class MilkingsManage extends Component
{
    use WithPagination;
    use Toast;

    public int $cattleId;
    public ?int $milking_id = null;

    public bool $showModal = false;

    public float $milk_quantity;
    public $milking_date;
    public ?string $notes;

    public function mount($cattleId): void
    {
        $this->cattleId = $cattleId;
    }

    public function render(): View
    {
        $chartData = $this->getChartData();

        $history = Milking::whereCattleId($this->cattleId)
            ->orderBy('milking_date', 'desc');

        $total = $history->sum('milk_quantity');
        $average = $history->avg('milk_quantity');
        $last = end($chartData['data']);

        $milkings = $history->paginate();

        return view('livewire.cattle-raising.cattle.milkings.milkings-manage', [
            'chartData' => $chartData,
            'milkings'  => $milkings,
            'total'     => $total,
            'average'   => $average,
            'last'      => $last
        ]);
    }

    public function showForm($milking_id = null): void
    {
        if ($milking_id == null) {
            $this->milking_date = now()->format('Y-m-d');
            $this->reset(['milk_quantity', 'notes']);
        } else {
            $milking = Milking::findOrFail($milking_id);

            $this->milk_quantity    = $milking->milk_quantity;
            $this->milking_date     = $milking->milking_date->format('Y-m-d');
            $this->notes            = $milking->notes;
            $this->milking_id       = $milking_id;
        }

        $this->showModal = true;
    }

    public function hideForm(): void
    {
        $this->milking_id = null;
        $this->showModal = false;
    }

    public function save(): void
    {
        if ($this->milking_id == null) {
            $validated = $this->validate([
                'milk_quantity' => ['required', 'numeric', 'min:0', 'max:999.999'],
                'milking_date'  => ['required', 'date'],
                'notes'         => ['nullable', 'string', 'max:500'],
            ]);

            $validated['cattle_id'] = $this->cattleId;

            Milking::create($validated);
            $message = 'Registro actualizado.';
        } else {
            $validated = $this->validate([
                'milk_quantity' => ['required', 'numeric', 'min:0', 'max:999.999'],
                'milking_date'  => ['required', 'date'],
                'notes'         => ['nullable', 'string', 'max:500'],
            ]);

            Milking::findOrFail($this->milking_id)->update($validated);
            $message = 'Registro agregado.';
        }

        $this->updateChart();
        $this->toastSuccess($message);
        $this->hideForm();
    }

    public function delete($id): void
    {
        Milking::findOrFail($id)->delete();
        $this->updateChart();
        $this->toastSuccess(text: 'Registro eliminado.');
    }

    private function getChartData(): array
    {
        $chartData = [
            'labels' => [],
            'data' => [],
        ];

        $history = Milking::whereCattleId($this->cattleId)
            ->orderBy('milking_date', 'desc')
            ->limit(50)
            ->get()->reverse();

        foreach ($history as $entry) {
            $chartData['labels'][] = $entry->milking_date->format('d/m/y');
            $chartData['data'][] = number_format($entry->milk_quantity, 1);
        }

        return $chartData;
    }

    private function updateChart(): void
    {
        $this->dispatch('updateMilkingChartData', newMilkingChartData: $this->getChartData());
    }

    public function export(): BinaryFileResponse
    {
        $items = Milking::whereCattleId($this->cattleId)
            ->orderByDesc('milking_date');

        $results = $items->get();

        $export = new ExportMilkings($results);
        $now = now()->format('Y-m-d');
        return Excel::download($export, "Oreños - $now.xlsx");
    }
}
