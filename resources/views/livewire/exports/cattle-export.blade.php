<div class="card" wire:ignore>
    <div class="card-header">
        <div class="card-title">Exportar Ganado</div>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
            </button>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-12 mb-1">
                <div class="input-group">
                    <input type="text" id="searchTerm-cattle" name="searchTerm" wire:model="searchTerm"
                        class="form-control" placeholder="Termino de busqueda..." aria-label="Campo de búsqueda">
                </div>
            </div>
        </div>

        <div class="row mt-3">
            <!-- ORDENAMIENTO -->
            <div class="col-md-3 col-6 mb-1">
                <select id="sortColumn" name="sortColumn" class="custom-select" wire:model="sortColumn">
                    <option value="id">Ordenar por ID</option>
                    <option value="birth_date">Ordenar por Edad</option>
                    <option value="name">Ordenar por Nombre</option>
                    <option value="ear_tag">Ordenar por Arete</option>
                    <option value="internal_tag">Ordenar por Numero Interno</option>
                    <option value="current_weight">Ordenar por Peso</option>
                </select>
            </div>

            <div class="col-md-3 col-6 mb-1">
                <select id="sortDirection" name="sortDirection" class="custom-select" wire:model="sortDirection">
                    <option value="desc">Descendente</option>
                    <option value="asc">Ascendente</option>
                </select>
            </div>

            <!-- FILTROS PRINCIPALES -->
            <div class="col-md-3 col-6 mb-1">
                <select id="sex" name="sex" class="custom-select" wire:model="filters.sex">
                    <x-adminlte-options :options="App\Enums\CattleRaising\Cattle\Sex::options()" empty-option="Filtrar por sexo del animal" />
                </select>
            </div>

            <div class="col-md-3 col-6 mb-1">
                <select id="zootechnicalCategory" name="zootechnicalCategory" class="custom-select"
                    wire:model="filters.zootechnical_category">
                    <x-adminlte-options :options="App\Enums\CattleRaising\Cattle\ZootechnicalCategory::options()" empty-option="Filtrar por categoría zootécnica" />
                </select>
            </div>

            <div class="col-md-3 col-6 mb-1">
                <select id="purpose" name="purpose" class="custom-select" wire:model="filters.purpose">
                    <x-adminlte-options :options="App\Enums\CattleRaising\Cattle\Purpose::options()" empty-option="Filtrar por propósito productivo" />
                </select>
            </div>

            <!-- ESTADOS -->
            <div class="col-md-3 col-6 mb-1">
                <select id="cattleStatus" name="cattleStatus" class="custom-select" wire:model="filters.cattle_status">
                    <x-adminlte-options :options="App\Enums\CattleRaising\Cattle\CattleStatus::options()" empty-option="Filtrar por estado" />
                </select>
            </div>

            <div class="col-md-3 col-6 mb-1">
                <select id="reproductiveStatus" name="reproductiveStatus" class="custom-select"
                    wire:model="filters.reproductive_status">
                    <x-adminlte-options :options="App\Enums\CattleRaising\Cattle\ReproductiveStatus::options()" empty-option="Filtrar por estado reproductivo" />
                </select>
            </div>

            <div class="col-md-3 col-6 mb-1">
                <select id="conceptionMethod" name="conceptionMethod" class="custom-select"
                    wire:model="filters.conception_method">
                    <x-adminlte-options :options="App\Enums\CattleRaising\Cattle\ConceptionMethod::options()" empty-option="Filtrar por método de concepción" />
                </select>
            </div>

            <div class="col-md-3 col-6 mb-1">
                <select id="healthStatus" name="healthStatus" class="custom-select" wire:model="filters.health_status">
                    <x-adminlte-options :options="App\Enums\CattleRaising\Cattle\HealthStatus::options()" empty-option="Filtrar por estado de salud" />
                </select>
            </div>

            <div class="col-md-3 col-6 mb-1">
                <select id="hornStatus" name="hornStatus" class="custom-select" wire:model="filters.horn_status">
                    <x-adminlte-options :options="App\Enums\CattleRaising\Cattle\HornsStatus::options()" empty-option="Filtrar por condición de cuernos" />
                </select>
            </div>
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
