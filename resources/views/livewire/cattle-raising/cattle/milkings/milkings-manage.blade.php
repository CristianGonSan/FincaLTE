<div class="row">
    <div class="col-12 mb-3">
        <a class="btn btn-outline-secondary mr-1" href="{{ route('cattle.show', $cattleId) . '#pills-production' }}">
            <i class="fa-solid fa-chevron-left mr-1"></i>Volver
        </a>
        <x-livewire.loading-button label="Exportar" theme="outline-success" class="mr-1" icon='file-excel'
            wire:click='export' wire:target='export' />

        <x-livewire.loading-button label="Registrar ordeño" theme="outline-primary" icon='plus' wire:click='showForm'
            wire:target='showForm()' />
    </div>

    <div class="col-md-3">
        <div class="info-box card-hover">
            <div class="info-box-content">
                <span class="info-box-text">Total</span>
                <span class="info-box-number">{{ number_format($total, 3) }} L</span>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="info-box card-hover">
            <div class="info-box-content">
                <span class="info-box-text">Promedio</span>
                <span class="info-box-number">{{ number_format($average, 3) }} L</span>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="info-box card-hover">
            <div class="info-box-content">
                <span class="info-box-text">Último Ordeño</span>
                <span class="info-box-number">{{ number_format($last, 3) }} L</span>
            </div>
        </div>
    </div>

    <div class="col-md-12">
        <div class="card" wire:key='chart'>
            <div class="card-body position-relative" style="height: 250px;" wire:ignore>
                <canvas id="milkingChartCanva"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-12">
        <div class="card" wire:key='table'>
            <div class="card-header border-0">
                <div class="card-title">ORDEÑOS</div>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover table-striped m-0">
                    <thead style="white-space: nowrap;">
                        <tr>
                            <th scope="col">Fecha</th>
                            <th scope="col">Litros</th>
                            <th scope="col">Notas</th>
                            <th scope="col" style="width: 1%; text-align: center;">Opciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($milkings as $milking)
                            <tr wire:key='milking-{{ $milking->id }}'>
                                <td style="white-space: nowrap;">
                                    {{ optional($milking->milking_date)->format('d/m/Y') }}
                                </td>
                                <td>{{ number_format($milking->milk_quantity, 3) }}</td>
                                <td>{{ $milking->notes ?? 'Sin Notas' }}</td>
                                <td class="d-flex py-2">
                                    <x-livewire.loading-button theme="outline-warning" class="btn-sm mr-1"
                                        icon='pen-to-square' wire:click='showForm({{ $milking->id }})'
                                        wire:target='showForm({{ $milking->id }})' />

                                    <x-livewire.loading-button theme="outline-danger" class="btn-sm" icon='trash'
                                        wire:click='delete({{ $milking->id }})'
                                        wire:target='delete({{ $milking->id }}' wire:swal-confirm="¿Eliminar Pesaje?"
                                        swal-icon="warning" />
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-muted">Ningún ordeño aun.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($milkings->hasPages())
                <div class="card-footer border-0 pb-0">
                    {{ $milkings->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Modal -->
    @if ($showModal)
        <div>
            <!-- Fondo oscurecido -->
            <div class="modal-backdrop show" style="z-index: 1040;"></div>

            <!-- Contenedor del modal -->
            <div class="modal fade show d-block" id="miModal" tabindex="-1" role="dialog" aria-modal="true"
                style="z-index: 1050;">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content" wire:click.outside="hideForm">
                        <form wire:submit.prevent="save">
                            <!-- Encabezado del modal -->
                            <div class="modal-header">
                                <p class="modal-title">
                                    {{ $milking_id == null ? 'Nuevo ordeño' : "Editar ordeño #{$milking_id}" }}
                                </p>
                                <button type="button" class="close" aria-label="Close" wire:click="hideForm">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>

                            <!-- Cuerpo del modal -->
                            <div class="modal-body">
                                <div class="form-row">
                                    <x-adminlte-input fgroup-class="col-md-6" name="milking_date"
                                        label="Fecha del Ordeño" type="date" wire:model="milking_date" />

                                    <x-adminlte-input fgroup-class="col-md-6" id="milkQuantityInput"
                                        name="milk_quantity" label="Litros" placeholder="litros de leche"
                                        type="number" min="0" max="999.999" step="0.001"
                                        wire:model="milk_quantity" required autofocus />

                                    <x-adminlte-textarea fgroup-class="col-12" name="notes" label="Notas"
                                        placeholder="Notas..." rows="5" maxlength="500" wire:model="notes" />
                                </div>
                            </div>

                            <!-- Pie del modal -->
                            <div class="modal-footer">
                                <x-livewire.loading-button label="Cerrar" theme="outline-secondary"
                                    icon="circle-xmark" wire:click='hideForm' wire:target='hideForm' />

                                <x-livewire.loading-button type="submit" label="Guardar" />
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>


@push('js')
    <script>
        document.addEventListener("livewire:initialized", () => {
            let $wire = Livewire.first();

            let milkingChartCanva = document.getElementById('milkingChartCanva').getContext('2d');

            let milkingChartData = @json($chartData);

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

            $wire.on('updateMilkingChartData', function(newData) {
                newMilkingChartData = newData.newMilkingChartData;

                milkingChart.data.labels = newMilkingChartData.labels;
                milkingChart.data.datasets[0].data = newMilkingChartData.data;

                milkingChart.update();
                milkingChart.resize();
            });
        });
    </script>
@endpush
