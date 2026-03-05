<?php

namespace App\Livewire\CattleRaising\CattleEvents;

use App\Exports\Excel\ExportCattleEvents;
use App\Models\CattleRaising\CattleEvent\CattleEvent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Livewire\Attributes\Session;

class CattleEventsList extends Component
{
    use WithPagination;

    #[Session]
    public string $searchTerm = '';
    #[Session]
    public int $perPage = 12;
    #[Session]
    public int $page = 1;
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

    public bool $showModal = false;
    public ?int $cattleEventId = null;


    public function mount(): void
    {
        $this->setPage($this->page);
    }

    public function render(): View
    {
        $selectedEvent = null;

        if ($this->cattleEventId != null) {
            $selectedEvent = CattleEvent::whereId($this->cattleEventId)->with([
                'cattle',
                'user',
                'eventMedications',
                'eventCollaborators'
            ])->first();
        }

        $cattleEvents = $this->getQuery()->paginate($this->perPage);

        return view('livewire.cattle-raising.cattle-events.cattle-events-list', [
            'cattleEvents'  => $cattleEvents,
            'selectedEvent' => $selectedEvent
        ]);
    }

    public function search(): void
    {
        $this->resetPage();
    }


    public function showEvent(int $cattleEventId): void
    {
        $this->cattleEventId = $cattleEventId;
        $this->showModal = true;
    }

    public function hideEvent(): void
    {
        $this->cattleEventId = null;
        $this->showModal = false;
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
            'filters',
            'startDate',
            'endDate'
        ]);
        $this->resetPage();
    }

    public function getQuery(): Builder
    {
        $query = CattleEvent::query();

        $query->with(['cattle:id,name,ear_tag,internal_tag']);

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

    public function export(): BinaryFileResponse
    {
        $query = $this->getQuery();
        $query->with(['cattle', 'user']);
        $results = collect($query->paginate($this->perPage)->items());

        $export = new ExportCattleEvents($results);

        return Excel::download($export, 'Eventos.xlsx');
    }
}
