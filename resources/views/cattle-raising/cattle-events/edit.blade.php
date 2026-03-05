@extends('adminlte::page')

@section('plugins.Select2', true)
@section('plugins.FilePond', true)

@section('content_header')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
            @if ($cattleId)
                <li class="breadcrumb-item"><a href="{{ route('cattle.index') }}">Ganado</a></li>
                <li class="breadcrumb-item">
                    <a href="{{ route('cattle.show', $cattleId) . '#pills-events' }}">Ejemplar #{{ $cattleId }}</a>
                </li>
            @else
                <li class="breadcrumb-item">
                    <a href="{{ route('cattle-events.index') }}">Eventos</a>
                </li>
            @endif
            <li class="breadcrumb-item active">Evento #{{ $cattleEventId }}</li>
            <li class="breadcrumb-item active" aria-current="page">Editar</li>
        </ol>
    </nav>
@endsection

@section('content')
    <livewire:CattleRaising.CattleEvents.CattleEventEdit :cattleEventId="$cattleEventId" :fixedId="$cattleId" />
@stop
