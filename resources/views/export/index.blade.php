@extends('adminlte::page')

@section('plugins.Chartjs4', true)

@section('title', 'Dashboard Ganadero')

@section('content')
    <div class="pt-3">
        <livewire:Exports.CattleExport />
    </div>

    <div class="mb-3">
        <livewire:Exports.EventsExport />
    </div>
@endsection
