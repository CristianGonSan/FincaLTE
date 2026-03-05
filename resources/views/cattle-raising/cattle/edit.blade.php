@extends('adminlte::page')

@section('plugins.Select2', true)
@section('plugins.FilePond', true)

@section('css')
    <style>
        .filepond--root {
            cursor: pointer;
        }

        .filepond--drop-label label {
            cursor: pointer;
        }
    </style>
@endsection

@section('content_header')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ route('cattle.index') }}">Ganado</a></li>
            <li class="breadcrumb-item"><a href="{{ route('cattle.show', $cattleId) }}">Ejemplar #{{ $cattleId }}</a></li>
            <li class="breadcrumb-item active">Editar</li>
        </ol>
    </nav>
@endsection

@section('content')
    <livewire:CattleRaising.Cattle.CattleEdit :cattleId="$cattleId" />
@endsection
