@php
    use App\Enums\CattleRaising\CattleEventType;
    use App\Enums\CattleRaising\Cattle\{
        ConceptionMethod,
        HealthStatus,
        HornsStatus,
        LifecycleStatus,
        ReproductiveStatus,
        Sex,
        ZootechnicalCategory,
    };
@endphp

<div class="row">
    <div class="col-md-4">
        <div class="card">
            @if ($url = $cattle->getProfilePhotoUrl())
                <a href="{{ $url }}" target="blank">
                    <img class="card-img-top" src="{{ $cattle->getProfilePhotoUrl('preview') }}"
                        alt="Foto de {{ $cattle->id }}">
                </a>
            @else
                <img class="card-img-top" src="{{ asset('img/logo/logo-small.png') }}" alt="Imagen por defecto">
            @endif

            <div class="card-body p-0">
                <div class="py-2 px-3 d-flex justify-content-between border-bottom">
                    <div class="text-muted">
                        {{ $cattle->breed->name }}
                    </div>
                    <div class="text-muted">
                        {{ $cattle->sex->label() }}
                    </div>
                </div>

                <div class="py-1 px-3 border-bottom">
                    <div class="row">
                        <div class="col-6">
                            <small class="text-muted">Arete</small><br>
                            {{ $cattle->ear_tag ?? 'N/A' }}
                        </div>
                        <div class="col-6">
                            <small class="text-muted">No. Interno</small><br>
                            {{ $cattle->internal_tag ?? 'N/A' }}
                        </div>
                    </div>
                </div>

                <div class="py-1 px-3 border-bottom">
                    <small class="text-muted">Nombre</small><br>
                    {{ $cattle->name ?? 'N/A' }}
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="row">
            <div class="col-md-4">
                <div class="info-box">
                    <span class="info-box-icon bg-info"><i class="fas fa-weight"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Peso</span>
                        <span id="current_weight"
                            class="info-box-number">{{ number_format($cattle->current_weight, 3) }} kg</span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-box">
                    <span class="info-box-icon bg-success"><i class="fas fa-leaf"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Estado</span>
                        <span class="info-box-number">{{ $cattle->cattle_status->label() }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    Detalles Básicos
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-2 d-flex justify-content-between">
                            <strong>Nacimiento:</strong>
                            <span>{{ $cattle->birth_date?->format('d/m/Y') ?? 'N/A' }}</span>
                        </div>
                        <div class="mb-2 d-flex justify-content-between">
                            <strong>Ingreso:</strong>
                            <span>{{ $cattle->entry_date?->format('d/m/Y') ?? 'N/A' }}</span>
                        </div>
                        <div class="mb-2 d-flex justify-content-between">
                            <strong>Edad:</strong>
                            <span>{{ $cattle->getAge() }}</span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-2 d-flex justify-content-between">
                            <strong>Propósito:</strong>
                            <span>{{ $cattle->purpose->label() }}</span>
                        </div>
                        <div class="mb-2 d-flex justify-content-between">
                            <strong>Cuernos:</strong>
                            <span>{{ $cattle->horns_status->label() }}</span>
                        </div>
                        <div class="mb-2 d-flex justify-content-between">
                            <strong>Categoría:</strong>
                            <span>{{ $cattle->zootechnical_category->label() }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <strong>Estado de Salud:</strong>
                <span>{{ $cattle->health_status->label() }}</span>

                @if ($cattle->health_status != HealthStatus::HEALTHY)

                    @if ($lastHealthEvent)
                        @php
                            $dataWrapper = $lastHealthEvent->getDataWrapper();
                        @endphp

                        @if (!$dataWrapper->isEmpty())
                            @php $healthStatus = $dataWrapper->getEnum('health_status'); @endphp
                            @if ($healthStatus === HealthStatus::SICK)
                                <div><strong>Enfermedad:</strong>
                                    {{ $dataWrapper->getValue('disease_name', 'Sin nombre') }}</div>
                            @endif
                            <div><strong>Partes afectadas:</strong>
                                {{ $dataWrapper->getValue('parts', 'Sin datos') }}</div>
                        @endif
                    @endif
                @endif
            </div>
        </div>

        <div class="card collapsed-card">
            <div class="card-header">
                <div class="card-title">Antecedentes</div>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse"><i
                            class="fas fa-plus"></i></button>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <strong>Madre</strong>
                        <div>
                            @if ($mother = $cattle->mother)
                                <a href="{{ route('cattle.show', $mother->id) }}" target="_blank">
                                    {{ $mother->identify() }}
                                </a>
                            @else
                                Desconocido
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6">
                        <strong>Padre</strong>
                        <div>
                            @if ($father = $cattle->father)
                                <a href="{{ route('cattle.show', $father->id) }}" target="_blank">
                                    {{ $father->identify() }}
                                </a>
                            @else
                                Desconocido
                            @endif
                        </div>
                    </div>
                </div>
                <hr>
                <div>
                    <strong>Método de Concepción:</strong>
                    <span>{{ $cattle->conception_method->label() }}</span>
                </div>

                @if ($cattle->notes)
                    <hr>
                    <div>
                        <strong>Notas:</strong>
                        <div class="text-muted">{{ $cattle->notes }}</div>
                    </div>
                @endif
            </div>
        </div>

        @if ($cattle->isFemale() && $cattle->reproductive_status == ReproductiveStatus::PREGNANT)

            <div class="card">
                <div class="card-body">
                    <strong>Estado Reproductivo:</strong>
                    <span>{{ $cattle->reproductive_status->label() }}</span>

                    @if ($cattle->reproductive_status == ReproductiveStatus::PREGNANT)
                        @php
                            $lastPalpationEvent = $cattle->lastEvent(CattleEventType::PALPATION);
                        @endphp

                        @if ($lastPalpationEvent)
                            @php
                                $dataWrapper = $lastPalpationEvent->getDataWrapper();
                            @endphp

                            @if (!$dataWrapper->isEmpty() && $dataWrapper->getBool('is_pregnant'))
                                @php
                                    $startDate = $dataWrapper->getDate('pregnancy_start_date');
                                    $endDate = $dataWrapper->getDate('estimated_due_date');

                                    if ($startDate && $endDate) {
                                        $totalDays = $startDate->diffInDays($endDate);
                                        $daysElapsed = $startDate->diffInDays(today());
                                        $percentage = min(
                                            max($totalDays > 0 ? ($daysElapsed / $totalDays) * 100 : 0, 0),
                                            100,
                                        );
                                    }
                                @endphp
                                <div>
                                    <i class="fas fa-calendar-alt mr-1"></i>
                                    <strong>Inicio:</strong>
                                    {{ $startDate?->format('d/m/Y') ?? $dataWrapper->getValue('pregnancy_start_date', 'Sin datos') }}
                                </div>
                                <div>
                                    <i class="fas fa-calendar-check mr-1"></i>
                                    <strong>Fecha estimada:</strong>
                                    {{ $endDate?->format('d/m/Y') ?? $dataWrapper->getValue('estimated_due_date', 'Sin datos') }}
                                </div>
                                @if ($dataWrapper->getBool('is_disrupted'))
                                    <p class="text-danger mb-0">La gestación fue interrumpida</p>
                                @elseif ($dataWrapper->getBool('is_completed'))
                                    <p class="text-success mb-0">Gestación completada (parto registrado)</p>
                                @elseif ($startDate && $endDate)
                                    <div class="mt-2">
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar bg-info" role="progressbar"
                                                aria-valuenow="{{ number_format($percentage, 0) }}" aria-valuemin="0"
                                                aria-valuemax="100"
                                                style="width: {{ number_format($percentage, 0) }}%">
                                                {{ number_format($percentage, 0) }}%
                                            </div>
                                        </div>
                                        <div class="text-muted mt-2">
                                            @if ($daysElapsed >= $totalDays)
                                                Completado
                                            @else
                                                Día {{ $daysElapsed }} de {{ $totalDays }}
                                                ({{ number_format($percentage, 0) }}%)
                                            @endif
                                        </div>
                                    </div>
                                @else
                                    <p class="text-muted mb-0">Faltan datos válidos para calcular el progreso.
                                    </p>
                                @endif
                            @endif
                        @endif
                    @endif
                </div>
            </div>
        @endif

        @if (!$descendants->isEmpty())
            <div class="card collapsed-card">
                <div class="card-header">
                    <div class="card-title">Descendencia</div>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i
                                class="fas fa-plus"></i></button>
                    </div>
                </div>
                <div class="card-body">
                    @foreach ($descendants as $descendant)
                        <div>
                            <a href="{{ route('cattle.show', $descendant->id) }}"
                                target="_blank">{{ $descendant->identify() }}</a>
                        </div>
                    @endforeach
                </div>
                @if ($descendants->hasPages())
                    <div class="card-footer p-2">
                        {{ $descendants->links() }}
                    </div>
                @endif
            </div>
        @endif
    </div>
</div>

@push('js')
    <script>
        Livewire.on('updatedWeight', (params) => {
            let formattedWeight = parseFloat(params.weight).toFixed(3);
            $('#current_weight').text(formattedWeight + ' kg');
        });
    </script>
@endpush
