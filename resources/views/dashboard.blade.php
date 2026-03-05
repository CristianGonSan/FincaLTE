@extends('adminlte::page')

@section('plugins.Chartjs4', true)

@section('title', 'Dashboard Ganadero')

@section('content_header')
    <h1>Resumen General</h1>
    <p class="text-muted mb-0">Los datos se actualizan cada hora</p>
@endsection

@section('content')
    <div class="row pt-2">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header border-0">
                    <div class="card-title">Ejemplares disponibles: {{ $totalCattle }}</div>
                </div>
                <div class="card-body pt-0 position-relative" style="height: 250px;" wire:ignore>
                    <canvas id="cattleChartCanva"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header border-0">
                    <div class="card-title">Producción de leche (Litros)</div>
                </div>
                <div class="card-body pt-0 position-relative" style="height: 250px;" wire:ignore>
                    <canvas id="milkingChartCanva"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-secondary">
                <div class="card-body">
                    <h6 class="text-muted">Variación de produccón del mes</h6>
                    <h3 class="fw-bold {{ $milkVariation > 0 ? 'text-succes' : 'text-danger' }}">{{ $milkVariation }}%</h3>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card border-secondary">
                <div class="card-body">
                    <h6 class="text-muted">Nacimientos (mes actual)</h6>
                    <h3 class="fw-bold">{{ $births }}</h3>
                </div>
            </div>
        </div>

        <div class="col-12">
            <h2>Comenzar</h2>
            <div class="row">
                <div class="col-md-3">
                    <a href="{{ route('cattle.create') }}" target="_blank" class="text-decoration-none">
                        <div class="card card-hover text-center">
                            <div class="card-body">
                                <i class="fas fa-cow fa-2x mb-2 text-primary"></i>
                                <h6 class="fw-bold">Registrar Ejemplar</h6>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-3">
                    <a href="{{ route('breeds.create') }}" target="_blank" class="text-decoration-none">
                        <div class="card card-hover text-center">
                            <div class="card-body">
                                <i class="fas fa-tags fa-2x mb-2 text-success"></i>
                                <h6 class="fw-bold">Registrar Raza</h6>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-3">
                    <a href="{{ route('cattle-events.create') }}" target="_blank" class="text-decoration-none">
                        <div class="card card-hover text-center">
                            <div class="card-body">
                                <i class="fas fa-calendar-plus fa-2x mb-2 text-warning"></i>
                                <h6 class="fw-bold">Registrar Evento</h6>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-3">
                    <a href="{{ route('medications.create') }}" target="_blank" class="text-decoration-none">
                        <div class="card card-hover text-center">
                            <div class="card-body">
                                <i class="fas fa-prescription-bottle-alt fa-2x mb-2 text-danger"></i>
                                <h6 class="fw-bold">Registrar Medicamento</h6>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-3">
                    <a href="{{ route('collaborators.create') }}" target="_blank" class="text-decoration-none">
                        <div class="card card-hover text-center">
                            <div class="card-body">
                                <i class="fas fa-user-plus fa-2x mb-2 text-info"></i>
                                <h6 class="fw-bold">Registrar Colaborador</h6>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-3">
                    <a href="{{ route('export.index') }}" target="_blank" class="text-decoration-none">
                        <div class="card card-hover text-center">
                            <div class="card-body">
                                <i class="fas fa-file-excel fa-2x mb-2 text-success"></i>
                                <h6 class="fw-bold">Exportar</h6>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        let cattleChartCanva = document.getElementById('cattleChartCanva').getContext('2d');

        let cattleChartData = @json($cattleChartData);

        const pieChart = new Chart(cattleChartCanva, {
            type: 'pie',
            data: {
                labels: cattleChartData.labels,
                datasets: [{
                    data: cattleChartData.data,
                    backgroundColor: [
                        '#4e73df', // azul
                        '#1cc88a', // verde
                        '#f6c23e', // amarillo
                        '#e74a3b', // rojo (opcional si hay más datos)
                        '#36b9cc' // cian (opcional si hay más datos)
                    ],
                    borderWidth: 1,
                    borderColor: '#fff',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'left',
                        labels: {
                            color: '#6c757d',
                            font: {
                                size: 12,
                                weight: 'bold'
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.label || '';
                                let value = context.parsed;
                                return `${value} animales`;
                            }
                        }
                    }
                }
            }
        });


        let milkingChartCanva = document.getElementById('milkingChartCanva').getContext('2d');

        let milkingChartData = @json($milkingsChartData);

        const milkingChart = new Chart(milkingChartCanva, {
            type: 'line',
            data: {
                labels: milkingChartData.labels,
                datasets: [{
                    data: milkingChartData.data,
                    borderColor: '#007bff',
                    borderWidth: 2,
                    tension: 0.3,
                    pointRadius: 3,
                    pointHoverRadius: 4,
                    pointBackgroundColor: '#007bff',
                    fill: true,
                    backgroundColor: '#007bff20'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: false,
                        ticks: {
                            color: '#6c757d', // gris claro
                            font: {
                                size: 10
                            }
                        },
                        grid: {
                            display: false
                        }
                    },
                    x: {
                        ticks: {
                            color: '#6c757d',
                            font: {
                                size: 10
                            }
                        },
                        grid: {
                            display: false
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        enabled: true,
                        callbacks: {
                            label: function(context) {
                                return context.parsed.y + ' L';
                            }
                        }
                    }
                }
            }
        });
    </script>
@endpush
