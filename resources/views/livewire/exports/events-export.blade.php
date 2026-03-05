<div class="card" wire:ignore>
    <div class="card-header">
        <div class="card-title">Exportar Eventos</div>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
            </button>
        </div>
    </div>

    <div class="card-body pb-2">
        <!-- Buscador -->
        <div class="row">
            <div class="col-md-12 mb-1">
                <div class="input-group">
                    <input type="text" id="searchTerm-event" name="searchTerm" wire:model="searchTerm"
                        class="form-control" placeholder="Termino de busqueda..." aria-label="Campo de búsqueda">
                </div>
            </div>
        </div>

        <!-- Filtros -->
        <div class="row mt-3">
            <div class="col-md-3 col-6 mb-1">
                <select id="sortColumn" name="sortColumn" class="custom-select" wire:model="sortColumn">
                    <option value="id">Ordenar por ID</option>
                    <option value="event_date">Ordenar por Fecha</option>
                    <option value="title">Ordenar por Titulo</option>
                </select>
            </div>

            <div class="col-md-3 col-6 mb-1">
                <select id="sortDirection" name="sortDirection" class="custom-select" wire:model="sortDirection">
                    <option value="desc">Descendente</option>
                    <option value="asc">Ascendente</option>
                </select>
            </div>

            <div class="col-md-6 col-12 mb-3">
                <select id="purpose" name="purpose" class="custom-select" wire:model="filters.event_type">
                    <x-adminlte-options :options="App\Enums\CattleRaising\CattleEventType::options()" empty-option="Filtrar por tipo" />
                </select>
            </div>

            <x-adminlte-input fgroup-class="col-md-3 col-6" name="startDate" label="Fecha de inicio" type="date"
                wire:model="startDate" />

            <x-adminlte-input fgroup-class="col-md-3 col-6" name="endDate" label="Fecha final" type="date"
                wire:model="endDate" />
        </div>
    </div>

    <div class="card-footer">
        <div class="row">
            <div class="col-md-3 col-12 mb-1">
                <x-livewire.loading-button label=" Reiniciar Filtros" theme="outline-danger" class="w-100"
                    icon='undo' wire:click='resetFilters' wire:target='resetFilters' />
            </div>

            <!-- EXPORTACIÓN -->
            <div class="col-md-3 col-12">
                <x-livewire.loading-button label="Exportar" theme="outline-success" class="w-100" icon='file-excel'
                    wire:click='export' wire:target='export' />
            </div>
        </div>
    </div>
</div>
