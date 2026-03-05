<div class="row">
    <div class="col-12 mb-3">
        <a class="btn btn-outline-secondary mr-1" href="{{ route('cattle.show', $cattleId) . '#pills-production' }}">
            <i class="fa-solid fa-chevron-left mr-1"></i>Volver
        </a>
        <x-livewire.loading-button label="Exportar" theme="outline-success" class="mr-1" icon='file-excel'
            wire:click='export' wire:target='export' />

        <x-livewire.loading-button label="Registrar pesaje" theme="outline-primary" icon='plus' wire:click='showForm'
            wire:target='showForm()' />

    </div>

    <div class="col-md-3">
        <div class="info-box card-hover">
            <div class="info-box-content">
                <span class="info-box-text">Nacimiento</span>
                @if ($birthWeight)
                    <span class="info-box-number">{{ number_format($birthWeight->weight, 3) }} kg</span>
                    <small class="text-muted d-block">{{ $birthWeight->weighing_date->format('d/m/Y') }}</small>
                @else
                    <span class="info-box-number text-muted">No registrado</span>
                    <small class="text-muted d-block">Fecha no disponible</small>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="info-box card-hover">
            <div class="info-box-content">
                <span class="info-box-text">Destete</span>
                @if ($weaningWeight)
                    <span class="info-box-number">{{ number_format($weaningWeight->weight, 3) }} kg</span>
                    <small class="text-muted d-block">{{ $weaningWeight->weighing_date->format('d/m/Y') }}</small>
                @else
                    <span class="info-box-number text-muted">No registrado</span>
                    <small class="text-muted d-block">Fecha no disponible</small>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="info-box card-hover">
            <div class="info-box-content">
                <span class="info-box-text">Último Pesaje</span>
                @if ($lastWeight)
                    <span class="info-box-number">{{ number_format($lastWeight->weight, 3) }} kg</span>
                    <small class="text-muted d-block">{{ $lastWeight->weighing_date->format('d/m/Y') }}</small>
                @else
                    <span class="info-box-number text-muted">No registrado</span>
                    <small class="text-muted d-block">Fecha no disponible</small>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-12">
        <div class="card" wire:key='chart'>
            <div class="card-body position-relative" style="height: 250px;" wire:ignore>
                <canvas id="weighingChartCanva"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-12">
        <div class="card" wire:key='table'>
            <div class="card-header border-0">
                <div class="card-title">PESAJES</div>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover table-striped m-0">
                    <thead style="white-space: nowrap;">
                        <tr>
                            <th scope="col">Fecha</th>
                            <th scope="col">Kilos</th>
                            <th scope="col">Tipo</th>
                            <th scope="col">Notas</th>
                            <th scope="col" style="width: 1%; text-align: center;">Opciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($weighings as $weighing)
                            <tr wire:key='weighing-{{ $weighing->id }}'>
                                <td style="white-space: nowrap;">
                                    {{ $weighing->weighing_date->format('d/m/Y') }}
                                </td>
                                <td>{{ number_format($weighing->weight, 3) }}</td>
                                <td>{{ $weighing->weighing_type->label() }}</td>
                                <td>{{ $weighing->notes ?? 'Sin Notas' }}</td>
                                <td class="d-flex py-2">
                                    <x-livewire.loading-button theme="outline-warning" class="btn-sm mr-1"
                                        icon='pen-to-square' wire:click='showForm({{ $weighing->id }})'
                                        wire:target='showForm({{ $weighing->id }})' />

                                    <x-livewire.loading-button theme="outline-danger" class="btn-sm" icon='trash'
                                        wire:click='delete({{ $weighing->id }})'
                                        wire:target='delete({{ $weighing->id }}' wire:swal-confirm="¿Eliminar Pesaje?"
                                        swal-icon="warning" />
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-muted">Ningún pesaje aun.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($weighings->hasPages())
                <div class="card-footer border-0 pb-0">
                    {{ $weighings->links() }}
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
            <div class="modal fade show d-block" tabindex="-1" role="dialog" aria-modal="true" style="z-index: 1050;">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content" wire:click.outside="hideForm">
                        <form wire:submit.prevent="save">
                            <!-- Encabezado del modal -->
                            <div class="modal-header">
                                <p class="modal-title">
                                    {{ $weighing_id == null ? 'Nuevo pesaje' : "Editar pesaje #{$weighing_id}" }}
                                </p>
                                <button type="button" class="close" aria-label="Close" wire:click="hideForm">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>

                            <!-- Cuerpo del modal -->
                            <div class="modal-body">
                                <div class="form-row">
                                    @if ($weighing_id == null)
                                        <x-adminlte-select fgroup-class="col-md-12" name="type"
                                            label="Tipo de pesaje" placeholder="Seleccione el tipo"
                                            wire:model="weighing_type">
                                            <x-adminlte-options :options="$weighingTypeOptions" />
                                        </x-adminlte-select>
                                    @else
                                        <x-adminlte-select fgroup-class="col-md-12" name="type"
                                            label="Tipo de pesaje" placeholder="Seleccione el tipo"
                                            wire:model="weighing_type" disabled>
                                            <x-adminlte-options :options="$weighingTypeOptions" />
                                        </x-adminlte-select>
                                    @endif

                                    <x-adminlte-input fgroup-class="col-md-6" name="weighing_date"
                                        label="Fecha del Pesaje" type="date" wire:model="weighing_date" />

                                    <x-adminlte-input fgroup-class="col-md-6" id="weightInput" name="weight"
                                        label="Peso (kg)" placeholder="peso" type="number" min="0"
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
        });
    </script>
@endpush
