<?php

namespace App\Livewire\Exports;

use App\Exports\Excel\ExportCattleEvents;
use App\Models\CattleRaising\CattleEvent\CattleEvent;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\View\View;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Livewire\Attributes\Session;

class EventsExport extends Component
{

    #[Session]
    public string $searchTerm = '';
    #[Session]
    public string $sortColumn = 'event_date';
    #[Session]
    public string $sortDirection = 'desc';
    #[Session]
    public array $filters = [];
    #[Session]
    public $startDate = null;
    #[Session]
    public $endDate = null;

    
    public function render(): View
    {
        return view('livewire.exports.events-export');
    }

    public function resetFilters(): void
    {
        $this->reset([
            'searchTerm',
            'sortColumn',
            'sortDirection',
            'filters',
            'startDate',
            'endDate'
        ]);
    }

    public function getQuery(): Builder
    {
        $query = CattleEvent::query();

        $query->with(['cattle', 'user']);

        if ($startDate = $this->startDate) {
            $query->where('event_date', '>=', $startDate);
        }

        if ($endDate = $this->endDate) {
            $query->where('event_date', '<=', $endDate);
        }

        foreach ($this->filters as $column => $value) {
            if ($value !== null && $value !== '') {
                $query->where($column, '=', $value);
            }
        }

        if ($term = $this->searchTerm) {
            $query->where(function ($q) use ($term) {
                $q->whereAny([
                    'title',
                    'notes'
                ], 'like', "%$term%")
                    ->orWhereHas('cattle', function ($q2) use ($term) {
                        $q2->whereAny([
                            'name',
                            'ear_tag',
                            'internal_tag'
                        ], 'like', "%$term%");
                    });
            });
        }

        $query->orderBy($this->sortColumn, $this->sortDirection);

        return $query;
    }

    public function resetSearchData(): void
    {
        $this->reset(['searchData']);
    }

    public function export(): BinaryFileResponse
    {
        $query = $this->getQuery();

        $results = $query->get();

        $export = new ExportCattleEvents($results);

        return Excel::download($export, 'Eventos.xlsx');
    }
}
