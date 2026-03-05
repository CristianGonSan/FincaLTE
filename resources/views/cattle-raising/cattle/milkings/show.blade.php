@extends('adminlte::page')

@section('plugins.Chartjs4', true)

@section('content_header')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ route('cattle.index') }}">Ganado</a></li>
            <li class="breadcrumb-item"><a href="{{ route('cattle.show', $cattleId) . '#pills-production' }}">Ejemplar
                    #{{ $cattleId }}</a></li>
            <li class="breadcrumb-item active">Historial de Ordeño</li>
        </ol>
    </nav>
@endsection

@section('content')
    <livewire:CattleRaising.Cattle.Milkings.MilkingsManage :cattleId="$cattleId" />
@endsection
