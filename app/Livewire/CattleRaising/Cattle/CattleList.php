<?php

namespace App\Livewire\CattleRaising\Cattle;

use App\Exports\Excel\ExportCattle;
use App\Models\CattleRaising\Cattle;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Livewire\Attributes\Session;

class CattleList extends Component
{
    use WithPagination;

    #[Session]
    public string $searchTerm = '';
    #[Session]
    public int $perPage = 12;
    #[Session]
    public int $page = 1;
    #[Session]
    public string $sortColumn = 'id';
    #[Session]
    public string $sortDirection = 'desc';
    #[Session]
    public array $filters = [];

    
    public function mount(): void
    {
        $this->setPage($this->page);
    }

    public function render(): View
    {
        $cattle = $this->getQuery()->paginate($this->perPage);

        return view('livewire.cattle-raising.cattle.cattle-list', [
            'cattle' => $cattle
        ]);
    }

    public function search(): void
    {
        $this->resetPage();
    }

    public function updatingPage($page): void
    {
        $this->page = $page;
    }

    public function resetFilters(): void
    {
        $this->reset([
            'searchTerm',
            'perPage',
            'page',
            'sortColumn',
            'sortDirection',
            'filters'
        ]);
        $this->resetPage();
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
        $results = collect($query->paginate($this->perPage)->items());

        $export = new ExportCattle($results);

        return Excel::download($export, 'Ganado.xlsx');
    }
}
