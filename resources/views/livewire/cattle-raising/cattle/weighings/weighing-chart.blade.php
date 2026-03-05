<div class="card">
    <!-- Encabezado -->
    <div class="card-header border-0">
        <div class="card-title">Pesaje <i class="fa-solid fa-weight-scale ml-1"></i></div>
    </div>

    <!-- Gráfico -->
    <div class="card-body pt-0 position-relative" style="height: 250px;" wire:ignore>
        <canvas id="weighingChartCanva"></canvas>
    </div>

    <!-- Pesajes -->
    <ul class="list-group list-group-flush">
        <li class="list-group-item py-1">
            <div class="row">
                <div class="col-4">
                    <small class="text-muted">Nacimiento</small><br>
                    {{ $birthWeight ? number_format($birthWeight, 0) : 'N/A' }} kg
                </div>
                <div class="col-4">
                    <small class="text-muted">Destete</small><br>
                    {{ $weighingWeight ? number_format($weighingWeight, 0) : 'N/A' }} kg
                </div>
                <div class="col-4">
                    <small class="text-muted">Ultimo Pesaje</small><br>
                    {{ $lastWeight ? number_format($lastWeight, 0) : 'N/A' }} kg
                </div>
            </div>
        </li>
    </ul>

    <!-- Botón para abrir modal -->
    <div class="card-footer">
        <x-livewire.loading-button label="Registrar pesaje" theme="outline-primary" class="mr-1" icon='plus'
            wire:click='showForm' wire:target='showForm' />

        <a class="btn btn-outline-info" href="{{ route('cattle.weighings', $cattleId) }}">Ver
            historial</a>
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
                                <p class="modal-title">Registrar pesaje</p>
                                <button type="button" class="close" aria-label="Close" wire:click="hideForm">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>

                            <!-- Cuerpo del modal -->
                            <div class="modal-body">
                                <div class="form-row">
                                    <x-adminlte-select fgroup-class="col-md-12" name="type" label="Tipo de pesaje *"
                                        placeholder="Seleccione el tipo" wire:model="weighing_type">
                                        <x-adminlte-options :options="$weighingTypes" />
                                    </x-adminlte-select>

                                    <x-adminlte-input fgroup-class="col-md-6" name="weighing_date"
                                        label="Fecha del Pesaje *" type="date" wire:model="weighing_date" />

                                    <x-adminlte-input fgroup-class="col-md-6" id="weightInput" name="weight"
                                        label="Peso (kg) *" placeholder="peso" type="number" min="0"
                                        max="9999.999" step="0.001" wire:model="weight" required autofocus />

                                    <x-adminlte-textarea fgroup-class="col-12" name="notes" label="Notas"
                                        placeholder="Notas..." rows="3" maxlength="500" wire:model="notes" />

                                    <div class="col-12">
                                        <p class="mb-0 small text-muted">
                                            Solo puede existir un pesaje de nacimiento y destete.
                                            Seleccionar alguno de estos reemplazará los existentes.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Pie del modal -->
                            <div class="modal-footer">
                                <x-livewire.loading-button label="Cerrar" theme="outline-secondary" icon="circle-xmark"
                                    wire:click='hideForm'  wire:target='hideForm' />

                                <x-livewire.loading-button type="submit" label="Guardar" />
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>


@script
    <script>
        let weighingChartCanva = document.getElementById('weighingChartCanva').getContext('2d');

        let weighingChartData = @json($chartData);

        const weighingChart = new Chart(weighingChartCanva, {
            type: 'line',
            data: {
                labels: weighingChartData.labels,
                datasets: [{
                    data: weighingChartData.data,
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
                                return context.parsed.y + ' kg';
                            }
                        }
                    }
                }
            }
        });

        $wire.on('updateWeighingChartData', function(newData) {
            newWeighingChartData = newData.newWeighingChartData;

            weighingChart.data.labels = newWeighingChartData.labels;
            weighingChart.data.datasets[0].data = newWeighingChartData.data;

            weighingChart.update();
            weighingChart.resize();
        });
    </script>
@endscript
