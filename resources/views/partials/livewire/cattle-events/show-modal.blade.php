@php
    use App\Enums\CattleRaising\CattleEventType;
    use App\Enums\CattleRaising\Cattle\HealthStatus;
    use App\Enums\CattleRaising\Cattle\ConceptionMethod;
    use App\Enums\CattleRaising\Cattle\HornsStatus;
    use Carbon\Carbon;
@endphp

@if ($showModal)
    <div>
        <div class="modal-backdrop show" style="z-index: 1040;"></div>

        <div class="modal fade show d-block" id="miModal" tabindex="-1" role="dialog" aria-modal="true"
            style="z-index: 1050;">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" wire:click.outside="hideEvent">

                    {{-- HEADER --}}
                    <div class="modal-header bg-light">
                        <div class="modal-title">
                            <h5 class="mb-1">
                                {{ $selectedEvent->event_type->label() }}
                                <i class="fas fa-circle ml-1"
                                    style="color: {{ $selectedEvent->event_type->color() }}"></i>
                            </h5>
                            <div class="text-muted">
                                {{ $cattleEvent->event_date->format('d/m/Y h:i A') }}
                                <span class="ml-1">({{ $selectedEvent->event_date->diffForHumans() }})</span>
                            </div>
                        </div>
                        <button type="button" class="close" aria-label="Close" wire:click="hideEvent">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    {{-- BODY --}}
                    <div class="modal-body overflow-auto pt-2" style="max-height: 60vh;">
                        <div class="form-row">

                            {{-- Título --}}
                            <div class="col-12 mb-3">
                                <p class="h5 font-weight-bold text-muted mb-0">
                                    {{ $selectedEvent->title ?? 'Sin título' }}</p>
                            </div>

                            {{-- Ejemplar --}}
                            <div class="col-12 mb-3">
                                <div class="text-muted mb-1">Ejemplar:</div>
                                <div>
                                    <a href="{{ route('cattle.show', $cattleEvent->cattle->id) }}" target="_blank">
                                        {{ $cattleEvent->cattle->identify() }}
                                    </a>
                                </div>
                            </div>

                            {{-- Datos específicos del evento --}}
                            @php
                                $dataWrapper = $selectedEvent->getDataWrapper();
                            @endphp

                            @if (!$dataWrapper->isEmpty())
                                <div class="col-12 mb-3">
                                    @switch($selectedEvent->event_type)

                                        {{-- SALUD --}}
                                        @case(CattleEventType::HEALTH)
                                            @php $healthStatus = $dataWrapper->getEnum('health_status'); @endphp
                                            <div><strong>Salud:</strong> {{ $healthStatus->label() }}</div>

                                            @if ($healthStatus !== HealthStatus::HEALTHY)
                                                @if ($healthStatus === HealthStatus::SICK)
                                                    <div><strong>Enfermedad:</strong>
                                                        {{ $dataWrapper->getValue('disease_name', 'Sin nombre') }}</div>
                                                @endif
                                                <div><strong>Partes afectadas:</strong>
                                                    {{ $dataWrapper->getValue('parts', 'Sin datos') }}</div>
                                            @endif
                                        @break

                                        {{-- ALIMENTACIÓN --}}
                                        @case(CattleEventType::FEEDING)
                                            <div><strong>Alimento:</strong>
                                                {{ $dataWrapper->getValue('food_name', 'Sin nombre') }}
                                            </div>
                                            <div><strong>Cantidad:</strong>
                                                {{ $dataWrapper->getNumberFormated('quantity', 3) }} kg
                                            </div>
                                        @break

                                        {{-- SUPLEMENTACIÓN --}}
                                        @case(CattleEventType::SUPPLEMENTATION)
                                            <div><strong>Suplemento:</strong>
                                                {{ $dataWrapper->getValue('supplement_name', 'Sin nombre') }}</div>
                                            <div><strong>Cantidad:</strong>
                                                {{ $dataWrapper->getNumberFormated('quantity', 3) }} kg
                                            </div>
                                        @break

                                        {{-- INSEMINACIÓN --}}
                                        @case(CattleEventType::INSEMINATION)
                                            @php $method = $dataWrapper->getEnum('conception_method'); @endphp
                                            <div><strong>Método:</strong> {{ $method->label() }}</div>
                                            <div><strong>Padre ID:</strong>
                                                {{ $dataWrapper->getValue('father_id', 'Sin datos') }}
                                            </div>

                                            @if ($method === ConceptionMethod::ARTIFICIAL)
                                                <div><strong>Pajilla:</strong>
                                                    {{ $dataWrapper->getValue('straw_id', 'Sin datos') }}</div>
                                            @elseif ($method === ConceptionMethod::EMBRYO_TRANSFER)
                                                <div><strong>Madre ID:</strong>
                                                    {{ $dataWrapper->getValue('mother_id', 'Sin datos') }}</div>
                                            @endif
                                        @break

                                        {{-- PALPACIÓN --}}
                                        @case(CattleEventType::PALPATION)
                                            <div>
                                                <strong>Resultado:</strong>
                                                {{ $dataWrapper->getBool('is_pregnant') ? 'Preñada' : 'No preñada' }}
                                            </div>

                                            @if ($dataWrapper->getBool('is_pregnant'))
                                                @php
                                                    $startDate = $dataWrapper->getDate('pregnancy_start_date');
                                                    $endDate = $dataWrapper->getDate('estimated_due_date');

                                                    if ($startDate && $endDate) {
                                                        $totalDays = $startDate->diffInDays($endDate);
                                                        $daysElapsed = $startDate->diffInDays(today());
                                                        $percentage = min(
                                                            max(
                                                                $totalDays > 0 ? ($daysElapsed / $totalDays) * 100 : 0,
                                                                0,
                                                            ),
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
                                                                aria-valuenow="{{ number_format($percentage, 0) }}"
                                                                aria-valuemin="0" aria-valuemax="100"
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
                                        @break

                                        {{-- NACIMIENTO --}}
                                        @case(CattleEventType::BIRTH)
                                            <div><strong>Descendiente ID:</strong>
                                                {{ $dataWrapper->getValue('descendant_id', 'Sin datos') }}</div>
                                        @break

                                        {{-- DESCORNADO --}}
                                        @case(CattleEventType::DEHORNING)
                                            @php $horns = $dataWrapper->getEnum('horns_status'); @endphp
                                            <div><strong>Cuernos:</strong> {{ $horns->label() }}</div>
                                        @break

                                        {{-- COSTO, COTIZACIÓN, VENTA --}}
                                        @case(CattleEventType::COST)
                                        @case(CattleEventType::QUOTATION)

                                        @case(CattleEventType::SALE)
                                            <div><strong>Monto:</strong> ${{ $dataWrapper->getNumberFormated('amount', 2) }}
                                            </div>
                                        @break

                                        {{-- SACRIFICIO --}}
                                        @case(CattleEventType::SLAUGHTERING)
                                            <div><strong>Carne obtenida:</strong>
                                                {{ $dataWrapper->getNumberFormated('meat_amount', 3) }} kg</div>
                                        @break

                                        @default
                                            <div class="text-muted">Sin información específica para este evento.</div>
                                    @endswitch
                                </div>
                            @endif


                            {{-- Medicaciones --}}
                            @if ($selectedEvent->eventMedications()->exists())
                                <div class="col-12 mb-3">
                                    <strong>Medicación:</strong>
                                    <ul class="pl-3 mb-0">
                                        @foreach ($selectedEvent->eventMedications as $eventMedication)
                                            <li>
                                                {{ $eventMedication->medication->name }} —
                                                <span class="text-muted">
                                                    {{ number_format($eventMedication->dose_amount, 3) }}
                                                    {{ $eventMedication->dose_unit?->label() ?? 'S/N' }}
                                                </span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            {{-- Colaboradores --}}
                            @if ($selectedEvent->eventCollaborators()->exists())
                                <div class="col-12 mb-3">
                                    <strong>Colaboradores:</strong>
                                    <ul class="pl-3 mb-0">
                                        @foreach ($selectedEvent->eventCollaborators as $eventCollaborator)
                                            <li>
                                                {{ $eventCollaborator->collaborator->name }} —
                                                <span
                                                    class="text-muted">{{ $eventCollaborator->role_in_activity ?? 'Sin rol específico' }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            {{-- Notas --}}
                            <div class="col-12 mb-3">
                                <strong>Notas:</strong>
                                <div class="text-pre-wrap">{{ $selectedEvent->notes ?? 'Sin notas' }}</div>
                            </div>

                            {{-- Usuario --}}
                            <div class="col-12 text-muted">
                                Registrado por:
                                <a href="{{ route('admin.users.edit', $selectedEvent->user->id) }}" target="_blank">
                                    {{ $selectedEvent->user->name }}
                                </a>
                            </div>

                        </div>
                    </div>

                    {{-- FOOTER --}}
                    <div class="modal-footer">
                        <x-livewire.loading-button label="Cerrar" theme="outline-secondary" icon="circle-xmark"
                            wire:click='hideEvent' wire:target='hideEvent' />

                        @if ($cattleId ?? false)
                            <a href="{{ route('cattle-events.edit', [$selectedEvent->id, 'cattleId' => $cattleId]) }}"
                                class="btn btn-outline-primary">
                                <i class="fas fa-edit mr-1"></i> Editar
                            </a>
                        @else
                            <a href="{{ route('cattle-events.edit', $selectedEvent->id) }}"
                                class="btn btn-outline-primary">
                                <i class="fas fa-edit mr-1"></i> Editar
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
