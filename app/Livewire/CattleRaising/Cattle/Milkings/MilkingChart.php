<?php

namespace App\Livewire\CattleRaising\Cattle\Milkings;

use App\Models\CattleRaising\Cattle;
use App\Models\CattleRaising\Milking;
use App\Traits\SweetAlert2\Livewire\Toast;
use Illuminate\View\View;
use Livewire\Component;

class MilkingChart extends Component
{
    use Toast;

    public int $cattleId;

    public bool $showModal = false;

    public float $milk_quantity;
    public $milking_date;
    public string $notes;



    public function mount($cattleId): void
    {
        $this->cattleId = $cattleId;
    }

    public function render(): View
    {
        $chartData = $this->getChartData();

        $history = Milking::whereCattleId($this->cattleId)
            ->orderBy('milking_date', 'desc')
            ->limit(20);

        $totalMilking       = number_format($history->sum('milk_quantity'), 1);
        $averageMilking     = number_format($history->avg('milk_quantity'), 1);

        $lastMilking = end(array: $chartData['data']);

        return view('livewire.cattle-raising.cattle.milkings.milking-chart', [
            'chartData'         => $chartData,
            'totalMilking'      => $totalMilking,
            'averageMilking'    => $averageMilking,
            'lastMilking'       => $lastMilking == false ? 0 : $lastMilking,
        ]);
    }

    public function showForm(): void
    {
        $this->milking_date = now()->format('Y-m-d');
        $this->reset(['milk_quantity', 'notes']);
        $this->showModal = true;
    }

    public function hideForm(): void
    {
        $this->showModal = false;
    }

    public function save(): void
    {
        $validated = $this->validate([
            'milk_quantity' => ['required', 'numeric', 'min:0', 'max:999.999'],
            'milking_date'  => ['required', 'date'],
            'notes'         => ['nullable', 'string', 'max:500'],
        ]);

        $validated['cattle_id'] = $this->cattleId;

        Milking::create($validated);

        $this->showModal = false;
        $this->updateChart();
        $this->toastSuccess('Ordeño agregado.');
    }

    private function getChartData(): array
    {
        $chartData = [
            'labels' => [],
            'data' => [],
        ];

        $history = Milking::whereCattleId($this->cattleId)
            ->orderBy('milking_date', 'desc')
            ->limit(20)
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
}
