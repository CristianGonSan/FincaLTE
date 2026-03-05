@extends('adminlte::page')

@section('plugins.Chartjs4', true)
@section('plugins.InputMask', true)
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
            <li class="breadcrumb-item active">{{ $cattle->id }}</li>
            <li class="breadcrumb-item active">Detalles</li>
        </ol>
    </nav>

    <div class="d-block mt-3">
        <ul class="nav nav-pills" id="pills-tab" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" id="pills-home-tab" data-toggle="pill" href="#pills-home" role="tab"
                    aria-controls="pills-home" aria-selected="true">
                    <i class="fa-solid fa-house mr-1"></i>
                    <span class="d-none d-sm-inline">Inicio</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="pills-production-tab" data-toggle="pill" href="#pills-production" role="tab"
                    aria-controls="pills-production" aria-selected="false">
                    <i class="fa-solid fa-chart-area mr-1"></i>
                    <span class="d-none d-sm-inline">Producción</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="pills-events-tab" data-toggle="pill" href="#pills-events" role="tab"
                    aria-controls="pills-events" aria-selected="false">
                    <i class="fa-solid fa-clipboard-list mr-1"></i>
                    <span class="d-none d-sm-inline">Seguimiento</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="pills-docs-tab" data-toggle="pill" href="#pills-docs" role="tab"
                    aria-controls="pills-docs" aria-selected="false">
                    <i class="fa-solid fa-file-alt mr-1"></i>
                    <span class="d-none d-sm-inline">Documentos</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="pills-settings-tab" data-toggle="pill" href="#pills-settings" role="tab"
                    aria-controls="pills-settings" aria-selected="false">
                    <i class="fa-solid fa-cog mr-1"></i>
                    <span class="d-none d-sm-inline">Ajustes</span>
                </a>
            </li>
        </ul>
    </div>
@endsection

@section('content')
    <div class="tab-content" id="pills-tabContent">
        <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
            @include('partials.cattle.show-home')
        </div>

        <div class="tab-pane fade" id="pills-production" role="tabpanel" aria-labelledby="pills-production-tab">
            <div class="row">
                <div class="col-md-6">
                    <livewire:CattleRaising.Cattle.Weighings.WeighingChart :cattleId="$cattle->id" />
                </div>
                @if ($cattle->isFemale())
                    <div class="col-md-6">
                        <livewire:CattleRaising.Cattle.Milkings.MilkingChart :cattleId="$cattle->id" />
                    </div>
                @endif
            </div>
        </div>

        <div class="tab-pane fade" id="pills-events" role="tabpanel" aria-labelledby="pills-events-tab">
            <livewire:CattleRaising.Cattle.CattleEventsList :cattleId="$cattle->id" lazy />
        </div>

        <div class="tab-pane fade" id="pills-docs" role="tabpanel" aria-labelledby="pills-docs-tab">
            <livewire:CattleRaising.Cattle.FilesManage :cattleId="$cattle->id" lazy />
        </div>

        <div class="tab-pane fade" id="pills-settings" role="tabpanel" aria-labelledby="pills-settings-tab">
            <livewire:CattleRaising.Cattle.CattleSettings :cattleId="$cattle->id" lazy />
        </div>
    </div>
@endsection

@section('js')
    <script>
        FilePond.registerPlugin(FilePondPluginImagePreview);

        $(document).ready(function() {
            var hash = window.location.hash;
            if (hash) {
                $('#pills-tab a[href="' + hash + '"]').tab('show');
            }
        });
    </script>
@endsection
