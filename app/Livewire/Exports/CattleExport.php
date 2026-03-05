<?php

namespace App\Livewire\Exports;

use App\Exports\Excel\ExportCattle;
use App\Models\CattleRaising\Cattle;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Livewire\Attributes\Session;

class CattleExport extends Component
{
    #[Session]
    public string $searchTerm = '';
    #[Session]
    public string $sortColumn = 'id';
    #[Session]
    public string $sortDirection = 'desc';
    #[Session]
    public array $filters = [];


    public function render(): View
    {
        return view('livewire.exports.cattle-export');
    }


    public function resetFilters(): void
    {
        $this->reset([
            'searchTerm',
            'sortColumn',
            'sortDirection',
            'filters'
        ]);
    }

    private function getQuery(): Builder
    {
        $query = Cattle::query();

        foreach ($this->filters as $column => $value) {
            if ($value !== null && $value !== '') {
                $query->where($column, '=', $value);
            }
        }

        if ($term = $this->searchTerm) {
            $query->whereAny([
                'name',
                'ear_tag',
                'internal_tag'
            ], 'like', "%$term%");
        }

        $query->orderBy($this->sortColumn, $this->sortDirection);

        return $query;
    }

    public function export(): BinaryFileResponse
    {
        $query = $this->getQuery();
        $query->with('breed');
        $results = $query->get();

        $export = new ExportCattle($results);

        return Excel::download($export, 'Ganado.xlsx');
    }
}
