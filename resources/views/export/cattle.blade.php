@extends('adminlte::page')

@section('plugins.Chartjs4', true)

@section('title', 'Dashboard Ganadero')

@section('content_header')
    <h1>Exportar Ganado</h1>
    <x-alert />
@endsection

@section('content')
    <div class="mb-3" wire:ignore>
        <div class="row">
            <!-- Buscador -->
            <div class="col-12 mb-1">
                <div class="input-group">
                    <input type="text" id="searchTerm" name="searchTerm" wire:model="listState.searchTerm"
                        wire:keydown.enter="search" class="form-control" placeholder="Termino de busqueda..."
                        aria-label="Campo de búsqueda">
                </div>
            </div>
        </div>

        <div class="row mt-3">
            <!-- ORDENAMIENTO -->
            <div class="col-md-3 col-6 mb-1">
                <select id="sortColumn" name="sortColumn" class="custom-select" wire:model="listState.sort.column"
                    wire:change='search'>
                    <option value="id">Ordenar por ID</option>
                    <option value="birth_date">Ordenar por Edad</option>
                    <option value="name">Ordenar por Nombre</option>
                    <option value="ear_tag">Ordenar por Arete</option>
                    <option value="internal_tag">Ordenar por Numero Interno</option>
                    <option value="current_weight">Ordenar por Peso</option>
                </select>
            </div>

            <div class="col-md-3 col-6 mb-1">
                <select id="sortDirection" name="sortDirection" class="custom-select" wire:model="listState.sort.direction"
                    wire:change='search'>
                    <option value="desc">Descendente</option>
                    <option value="asc">Ascendente</option>
                </select>
            </div>

            <!-- FILTROS PRINCIPALES -->
            <div class="col-md-3 col-6 mb-1">
                <select id="sex" name="sex" class="custom-select" wire:model="listState.filters.sex"
                    wire:change='search'>
                    <x-adminlte-options :options="App\Enums\CattleRaising\Cattle\Sex::options()" empty-option="Filtrar por sexo del animal" />
                </select>
            </div>

            <div class="col-md-3 col-6 mb-1">
                <select id="zootechnicalCategory" name="zootechnicalCategory" class="custom-select"
                    wire:model="listState.filters.zootechnical_category" wire:change='search'>
                    <x-adminlte-options :options="App\Enums\CattleRaising\Cattle\ZootechnicalCategory::options()" empty-option="Filtrar por categoría zootécnica" />
                </select>
            </div>

            <div class="col-md-3 col-6 mb-1">
                <select id="purpose" name="purpose" class="custom-select" wire:model="listState.filters.purpose"
                    wire:change='search'>
                    <x-adminlte-options :options="App\Enums\CattleRaising\Cattle\Purpose::options()" empty-option="Filtrar por propósito productivo" />
                </select>
            </div>

            <!-- ESTADOS -->
            <div class="col-md-3 col-6 mb-1">
                <select id="cattleStatus" name="cattleStatus" class="custom-select"
                    wire:model="listState.filters.cattle_status" wire:change='search'>
                    <x-adminlte-options :options="App\Enums\CattleRaising\Cattle\CattleStatus::options()" empty-option="Filtrar por estado" />
                </select>
            </div>

            <div class="col-md-3 col-6 mb-1">
                <select id="reproductiveStatus" name="reproductiveStatus" class="custom-select"
                    wire:model="listState.filters.reproductive_status" wire:change='search'>
                    <x-adminlte-options :options="App\Enums\CattleRaising\Cattle\ReproductiveStatus::options()" empty-option="Filtrar por estado reproductivo" />
                </select>
            </div>

            <div class="col-md-3 col-6 mb-1">
                <select id="conceptionMethod" name="conceptionMethod" class="custom-select"
                    wire:model="listState.filters.conception_method" wire:change='search'>
                    <x-adminlte-options :options="App\Enums\CattleRaising\Cattle\ConceptionMethod::options()" empty-option="Filtrar por método de concepción" />
                </select>
            </div>

            <div class="col-md-3 col-6 mb-1">
                <select id="healthStatus" name="healthStatus" class="custom-select"
                    wire:model="listState.filters.health_status" wire:change='search'>
                    <x-adminlte-options :options="App\Enums\CattleRaising\Cattle\HealthStatus::options()" empty-option="Filtrar por estado de salud" />
                </select>
            </div>

            <div class="col-md-3 col-6 mb-1">
                <select id="hornStatus" name="hornStatus" class="custom-select" wire:model="listState.filters.horn_status"
                    wire:change='search'>
                    <x-adminlte-options :options="App\Enums\CattleRaising\Cattle\HornsStatus::options()" empty-option="Filtrar por condición de cuernos" />
                </select>
            </div>

            <div class="col-md-3 col-12 mb-1">
                <x-livewire.loading-button class="btn-outline-danger w-100" icon='undo' target='resetState'
                    wire:click='resetState'>
                    Reiniciar Filtros
                </x-livewire.loading-button>
            </div>

            <!-- EXPORTACIÓN -->
            <div class="col-md-3 col-6">
                <x-livewire.loading-button class="btn-outline-success w-100" icon='file-excel' target='export'
                    wire:click='export'>
                    Exportar
                </x-livewire.loading-button>
            </div>
        </div>
    </div>
@endsection
