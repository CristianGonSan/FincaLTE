@extends('adminlte::page')

@section('content_header')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
            <li class="breadcrumb-item active">Eventos</li>
        </ol>
    </nav>
@stop

@section('content')
    <div class="mb-3">
        <a href="{{ route('cattle-events.create') }}" class="btn btn-outline-primary">
            <i class="fas fa-fw fa-plus mr-1"></i>Crear evento
        </a>
    </div>

    <livewire:CattleRaising.CattleEvents.CattleEventsList />
@endsection
