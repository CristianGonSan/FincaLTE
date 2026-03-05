<div>
    <h1 class="h4">Editar Evento #{{ $cattleEvent->id }} - {{ $cattleEvent->event_type->label() }}</h1>

    <form wire:submit.prevent="save" class="row mb-3">
        <div class="col-md-7">
            <div class="card">
                <div class="card-body form-row">
                    <x-adminlte-input fgroup-class="col-md-12" id="title" name="title" label="Titulo del Evento"
                        placeholder="titulo" type="text" maxlength="255" wire:model="title" />

                    <x-form.select-wire-ignore fgroup-class="col-md-12" name="cattleId" label="Ejemplar *" disabled>
                    </x-form.select-wire-ignore>

                    <x-form.select-wire-ignore fgroup-class="col-md-6" name="event_type" label="Tipo de Evento *"
                        wire:loading.attr='disabled'>
                        @foreach (\App\Enums\CattleRaising\CattleEventType::optGroup() as $groupLabel => $events)
                            <optgroup label="{{ $groupLabel }}">
                                @foreach ($events as $event)
                                    <option value="{{ $event->value }}"
                                        @if ($event == $event_type) selected @endif>
                                        {{ $event->label() }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </x-form.select-wire-ignore>

                    <x-adminlte-input fgroup-class="col-md-6" name="event_date" label="Fecha del evento *"
                        type="datetime-local" wire:model="event_date" required />

                    <div class="col-12">
                        <div class="card card-outline card-info text-muted"
                            style="border-color: {{ $event_type->color() }}">
                            <div class="card-body py-2 d-flex align-items-center">
                                <span>{{ $event_type->description() }}</span>
                                <i class="fas fa-spinner fa-spin ml-auto" wire:loading wire:target='setEventType'></i>
                            </div>
                        </div>
                    </div>

                    @include('partials.livewire.cattle-events.inputs')

                    <div class="col-12">
                        <hr>
                    </div>

                    <x-adminlte-textarea fgroup-class="col-md-12" name="notes" label="Notas"
                        placeholder="Notas del evento..." rows="4" maxlength="2000" wire:model="notes" />
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card">
                <div class="card-header border-0" wire:ignore>
                    <ul class="nav nav-tabs card-header-tabs" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="medications-tab" data-toggle="tab" href="#medications"
                                role="tab" aria-controls="medications" aria-selected="true">Medicamentos</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="collaborators-tab" data-toggle="tab" href="#collaborators"
                                role="tab" aria-controls="collaborators" aria-selected="false">Colaboradores</a>
                        </li>
                    </ul>
                </div>

                <div class="tab-content" id="myTabContent" wire:ignore.self>
                    <div class="tab-pane fade show active" id="medications" role="tabpanel"
                        aria-labelledby="medications-tab" wire:ignore.self>
                        <div class="card-body pb-1">
                            <x-form.select-wire-ignore name="medicationSelect" label="Agregar Medicamento"
                                wire:loading.attr='disabled' wire:target='save'>
                            </x-form.select-wire-ignore>

                            @forelse ($seletedMedications as $index => $mediaction)
                                <div class="card card-outline card-success" wire:key='medication-{{ $index }}'>
                                    <div class="card-body p-2">
                                        <p class="mb-2">{{ $mediaction['name'] }}</p>

                                        <div class="input-group">
                                            <input type="number" class="form-control" placeholder="Dosis"
                                                step="0.001" max="99999.999"
                                                wire:model='seletedMedications.{{ $index }}.dose_amount'>
                                            <select class="custom-select"
                                                wire:model='seletedMedications.{{ $index }}.dose_unit'>
                                                <x-adminlte-options :options="App\Enums\CattleRaising\DoseUnit::options()"
                                                    empty-option="Seleccione la unidad" />
                                            </select>

                                            <div class="input-group-append">
                                                <button type="button" class="btn btn-danger btn-sm px-3"
                                                    wire:click='removeMedication("{{ $index }}")'
                                                    wire:loading.attr='disabled'>
                                                    <i class="fas fa-trash" wire:loading.remove
                                                        wire:target='removeMedication("{{ $index }}")'></i>
                                                    <i class="fas fa-spinner fa-spin" wire:loading
                                                        wire:target='removeMedication("{{ $index }}")'></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="card">
                                    <div class="card-body text-center">
                                        <p class="text-muted m-0">Sin Medicación.</p>
                                    </div>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <div class="tab-pane fade" id="collaborators" role="tabpanel"
                        aria-labelledby="collaborators-tab" wire:ignore.self>
                        <div class="card-body pb-1">
                            <x-form.select-wire-ignore name="collaboratorSelect" label="Agregar Colaborador"
                                wire:loading.attr='disabled' wire:target='save'>
                            </x-form.select-wire-ignore>

                            @forelse ($seletedCollaborators as $index => $collaborator)
                                <div class="card card-outline card-warning"
                                    wire:key='collaborator-{{ $index }}'>
                                    <div class="card-body p-2">
                                        <p class="mb-2">{{ $collaborator['name'] }}</p>
                                        <div class="input-group">
                                            <input class="form-control" placeholder="Rol en la actividad"
                                                type="text" maxlength="255"
                                                wire:model='seletedCollaborators.{{ $index }}.role_in_activity'>

                                            <div class="input-group-append">
                                                <button type="button" class="btn btn-danger btn-sm px-3"
                                                    wire:click='removeCollaborator("{{ $index }}")'
                                                    wire:loading.attr='disabled'>
                                                    <i class="fas fa-trash" wire:loading.remove
                                                        wire:target='removeCollaborator("{{ $index }}")'></i>
                                                    <i class="fas fa-spinner fa-spin" wire:loading
                                                        wire:target='removeCollaborator("{{ $index }}")'></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="card">
                                    <div class="card-body text-center">
                                        <p class="text-muted m-0">Sin Colaboradores.</p>
                                    </div>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <x-livewire.loading-button type='submit' label="Guardar cambios" />

            <a href="{{ $fixedId ? route('cattle.show', $fixedId) . '#pills-events' : route('cattle-events.index') }}"
                class="btn btn-outline-secondary ml-1">
                Cancelar
            </a>
        </div>
    </form>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Creado:</span>
                        <span>{{ $cattleEvent->created_at->diffForHumans() }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Actualizado:</span>
                        <span>{{ $cattleEvent->updated_at->diffForHumans() }}</span>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        @php
                            $user = $cattleEvent->user;
                        @endphp

                        <span class="text-muted">Por:</span>
                        @if ($user)
                            <span>
                                <a href="{{ route('admin.users.edit', $user->id) }}" target="_blank">
                                    {{ $user->email }}</a>
                            </span>
                        @else
                            <span>Desconcodio</span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <x-livewire.loading-button label="Eliminar" theme="outline-danger" icon="trash"
                    wire:click="delete" wire:target="delete" wire:swal-confirm="¿Eliminar Evento?"
                    swal-icon="warning" />
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        document.addEventListener("livewire:initialized", () => {
            const $wire = Livewire.first();

            let select2Builder = new LivewireSelect2Builder($wire);

            const cattleSelect = select2Builder.selector('#cattleId').wireModel('cattleId')
                .appendConfig({
                    placeholder: 'Seleccionar ejemplar',
                    ajax: {
                        url: "{{ route('lookups.cattle.select2') }}",
                        dataType: 'json',
                        delay: 250,
                        cache: true
                    },
                }).build();

            const cattleId = @json($cattleId);
            const cattleText = @json($cattleText);

            const cattleOption = new Option(cattleText, cattleId, true, true);
            cattleSelect.append(cattleOption).trigger('change');



            select2Builder = new LivewireSelect2Builder($wire);

            const medicationSelect = select2Builder.selector('#medicationSelect')
                .appendConfig({
                    placeholder: 'Agregar medicamento',
                    ajax: {
                        url: "{{ route('lookups.medications.select2') }}",
                        dataType: 'json',
                        delay: 250,
                        cache: true
                    },
                    templateResult(option) {
                        if (!option.id) return option.text;

                        if (option.description) {
                            return $(
                                `<span>
                                <strong>${option.text}</strong><br>
                                <small>${option.description}</small>
                            </span>`
                            );
                        }
                        return option.text;
                    },
                }).build();

            medicationSelect.on('change', function() {
                select = $(this);
                value = select.val();
                if (value) {
                    $wire.addMedication(value);
                }
            });

            Livewire.on('addedMedication', () => {
                medicationSelect.val(null).trigger('change');
            });



            const collaboratorSelect = select2Builder.selector('#collaboratorSelect')
                .appendConfig({
                    placeholder: 'Agregar colaborador',
                    ajax: {
                        url: "{{ route('lookups.collaborators.select2') }}",
                        dataType: 'json',
                        delay: 250,
                        cache: true
                    },
                }).build();

            collaboratorSelect.on('change', function() {
                select = $(this);
                value = select.val();
                if (value) {
                    $wire.addCollaborator(value);
                }
            });

            Livewire.on('addedCollaborator', () => {
                collaboratorSelect.val(null).trigger('change');
            });



            const eventType = $('#event_type').select2({
                theme: 'bootstrap4',
                language: 'es',
                width: '100%',
                placeholder: 'Seleccionar tipo de evento',
            });

            eventType.on('change', function() {
                const select = $(this);
                $wire.setEventType(select.val());
            });
        });
    </script>
@endpush
