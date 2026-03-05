<div>
    <div class="mb-3">
        <a href="{{ route('cattle-events.create', ['cattleId' => $cattleId]) }}" class="btn btn-outline-primary">
            <i class="fas fa-fw fa-plus mr-1"></i>Registrar evento
        </a>
    </div>
    <x-livewire.table.search-pane>
        <div class="row mt-3">
            <div class="col-md-3 col-6 mb-1">
                <select id="sortColumn" name="sortColumn" class="custom-select" wire:model="sortColumn"
                    wire:change='search'>
                    <option value="id">Ordenar por ID</option>
                    <option value="event_date">Ordenar por Fecha</option>
                    <option value="title">Ordenar por Titulo</option>
                </select>
            </div>

            <div class="col-md-3 col-6 mb-1">
                <select id="sortDirection" name="sortDirection" class="custom-select" wire:model="sortDirection"
                    wire:change='search'>
                    <option value="desc">Descendente</option>
                    <option value="asc">Ascendente</option>
                </select>
            </div>

            <div class="col-md-6 col-12 mb-3">
                <select id="purpose" name="purpose" class="custom-select" wire:model="filters.event_type"
                    wire:change='search'>
                    <x-adminlte-options :options="App\Enums\CattleRaising\CattleEventType::options()" empty-option="Filtrar por tipo" />
                </select>
            </div>

            <div class="col-md-3 col-6">
                <x-adminlte-input name="startDate" label="Fecha de inicio" type="date" wire:model="startDate"
                    wire:change='search' />
            </div>

            <div class="col-md-3 col-6">
                <x-adminlte-input name="endDate" label="Fecha final" type="date" wire:model="endDate"
                    wire:change='search' />
            </div>

            <div class="col-md-6"></div>

            <div class="col-md-3 col-12 mb-1">
                <x-livewire.loading-button label="Reiniciar Filtros" theme="outline-danger" class="w-100"
                    icon='undo' wire:click='resetFilters' wire:target='resetFilters' />
            </div>

            <div class="col-md-3 col-6 mb-1">
                <x-livewire.loading-button label="Exportar" theme="outline-success" class="w-100" icon='file-excel'
                    wire:click='export' wire:target='export' />
            </div>
        </div>
    </x-livewire.table.search-pane>

    <!-- Tarjetas -->
    <div class="row mt-3">
        @forelse ($cattleEvents as $cattleEvent)
            <div class="col-md-4">
                <div class="card card-hover" style="cursor: pointer" wire:click='showEvent({{ $cattleEvent->id }})'>
                    <div class="card-body py-3">
                        <!-- Tipo de actividad -->
                        <div>
                            {{ $cattleEvent->event_type->label() }} <i class="fas fa-circle ml-1"
                                style="color: {{ $cattleEvent->event_type->color() }}"></i>
                        </div>

                        <!-- Fecha -->
                        <div class="text-muted">
                            {{ $cattleEvent->event_date->format('d/m/Y h:i A') }}
                        </div>

                        <!-- Identificación del ganado -->
                        <div class="text-truncate mb-1">
                            {{ $cattleEvent->cattle->identify() }}
                        </div>

                        <!-- Título -->
                        <div class="text-muted text-truncate">
                            {{ Str::limit($cattleEvent->title ?? 'Sin Titulo', 100) }}
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card p-3">
                    Sin resultados, pruebe cambiar los filtros.
                </div>
            </div>
        @endforelse
    </div>

    <!-- Paginación -->
    {{ $cattleEvents->links() }}

    <!-- Modal -->
    @include('partials.livewire.cattle-events.show-modal')
</div>
