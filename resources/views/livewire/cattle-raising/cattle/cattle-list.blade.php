<div>
    <x-livewire.table.search-pane>
        <div class="row mt-3">
            <!-- ORDENAMIENTO -->
            <div class="col-md-3 col-6 mb-1">
                <select id="sortColumn" name="sortColumn" class="custom-select" wire:model="sortColumn" wire:change='search'>
                    <option value="id">Ordenar por ID</option>
                    <option value="birth_date">Ordenar por Edad</option>
                    <option value="name">Ordenar por Nombre</option>
                    <option value="ear_tag">Ordenar por Arete</option>
                    <option value="internal_tag">Ordenar por Numero Interno</option>
                    <option value="current_weight">Ordenar por Peso</option>
                </select>
            </div>

            <div class="col-md-3 col-6 mb-1">
                <select id="sortDirection" name="sortDirection" class="custom-select" wire:model="sortDirection"
                    wire:change='search'>
                    <option value="desc">Descendente</option>
                    <option value="asc">Ascendente</option>
                </select>
            </div>

            <!-- FILTROS PRINCIPALES -->
            <div class="col-md-3 col-6 mb-1">
                <select id="sex" name="sex" class="custom-select" wire:model="filters.sex"
                    wire:change='search'>
                    <x-adminlte-options :options="App\Enums\CattleRaising\Cattle\Sex::options()" empty-option="Filtrar por sexo del animal" />
                </select>
            </div>

            <div class="col-md-3 col-6 mb-1">
                <select id="zootechnicalCategory" name="zootechnicalCategory" class="custom-select"
                    wire:model="filters.zootechnical_category" wire:change='search'>
                    <x-adminlte-options :options="App\Enums\CattleRaising\Cattle\ZootechnicalCategory::options()" empty-option="Filtrar por categoría zootécnica" />
                </select>
            </div>

            <div class="col-md-3 col-6 mb-1">
                <select id="purpose" name="purpose" class="custom-select" wire:model="filters.purpose"
                    wire:change='search'>
                    <x-adminlte-options :options="App\Enums\CattleRaising\Cattle\Purpose::options()" empty-option="Filtrar por propósito productivo" />
                </select>
            </div>

            <!-- ESTADOS -->
            <div class="col-md-3 col-6 mb-1">
                <select id="cattleStatus" name="cattleStatus" class="custom-select" wire:model="filters.cattle_status"
                    wire:change='search'>
                    <x-adminlte-options :options="App\Enums\CattleRaising\Cattle\CattleStatus::options()" empty-option="Filtrar por estado" />
                </select>
            </div>

            <div class="col-md-3 col-6 mb-1">
                <select id="reproductiveStatus" name="reproductiveStatus" class="custom-select"
                    wire:model="filters.reproductive_status" wire:change='search'>
                    <x-adminlte-options :options="App\Enums\CattleRaising\Cattle\ReproductiveStatus::options()" empty-option="Filtrar por estado reproductivo" />
                </select>
            </div>

            <div class="col-md-3 col-6 mb-1">
                <select id="conceptionMethod" name="conceptionMethod" class="custom-select"
                    wire:model="filters.conception_method" wire:change='search'>
                    <x-adminlte-options :options="App\Enums\CattleRaising\Cattle\ConceptionMethod::options()" empty-option="Filtrar por método de concepción" />
                </select>
            </div>

            <div class="col-md-3 col-6 mb-1">
                <select id="healthStatus" name="healthStatus" class="custom-select" wire:model="filters.health_status"
                    wire:change='search'>
                    <x-adminlte-options :options="App\Enums\CattleRaising\Cattle\HealthStatus::options()" empty-option="Filtrar por estado de salud" />
                </select>
            </div>

            <div class="col-md-3 col-6 mb-1">
                <select id="hornStatus" name="hornStatus" class="custom-select" wire:model="filters.horn_status"
                    wire:change='search'>
                    <x-adminlte-options :options="App\Enums\CattleRaising\Cattle\HornsStatus::options()" empty-option="Filtrar por condición de cuernos" />
                </select>
            </div>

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

    <div class="row pt-3">
        @forelse ($cattle as $cattleItem)
            <div class="col-md-3 col-sm-4" wire:key='cattleItem-{{ $cattleItem->id }}'>
                <a href="{{ route('cattle.show', $cattleItem->id) }}" class="text-decoration-none text-dark">
                    <div class="card card-hover {{ $cattleItem->isDisabled() ? 'card-disabled' : '' }}">
                        @if ($url = $cattleItem->getProfilePhotoUrl('thumb'))
                            <img class="card-img-top" src="{{ $url }}" alt="Foto de {{ $cattleItem->name }}">
                        @else
                            <img class="card-img-top" src="{{ asset('img/logo/logo-small.png') }}"
                                alt="Imagen por defecto">
                        @endif

                        <div class="card-body p-0">
                            <div class="py-1 px-3 border-bottom">
                                <div class="row">
                                    <div class="col-6">
                                        <small class="text-muted">Arete</small><br>
                                        {{ $cattleItem->ear_tag ?? 'N/A' }}
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted">No. Interno</small><br>
                                        {{ $cattleItem->internal_tag ?? 'N/A' }}
                                    </div>
                                </div>
                            </div>

                            <div class="py-1 px-3 border-bottom">
                                {{ $cattleItem->name ?? 'Sin nombre.' }}
                            </div>

                            <div class="py-1 px-3 d-flex justify-content-between border-bottom">
                                <div>
                                    {{ $cattleItem->breed->name }}
                                </div>
                                <div>
                                    {{ $cattleItem->isMale() ? 'Macho' : 'Hembra' }}
                                </div>
                            </div>

                            <div class="pt-1 pb-2 px-3 d-flex justify-content-between">
                                <div>{{ number_format($cattleItem->current_weight, 0) ?? 'N/A' }} kg</div>
                                <div>{{ $cattleItem->getAge() }}</div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12">
                <div class="card p-3">
                    No hay regitros.
                </div>
            </div>
        @endforelse
    </div>

    {{ $cattle->links() }}
</div>
