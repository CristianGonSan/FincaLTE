<div>
    <h1 class="h4">{{ $identify }}</h1>

    <form wire:submit.prevent="save" class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <fieldset>
                        <legend class="h5">Identificación</legend>
                        <div class="form-row ">
                            <div class="form-group col-md-12" wire:ignore>
                                <label for="filepond">Imagen</label>
                                <input type="file" id="filepond" name="filepond"
                                    accept="image/jpeg,image/png,image/webp" />
                            </div>
                        </div>
                        <div class="form-row">
                            <x-adminlte-input fgroup-class="col-md-4" name="name" label="Nombre" placeholder="nombre"
                                type="text" maxlength="128" wire:model="name" autofocus />

                            <x-adminlte-input fgroup-class="col-md-4" name="ear_tag" label="Arete"
                                placeholder="numero de arete" type="text" maxlength="64" wire:model="ear_tag" />

                            <x-adminlte-input fgroup-class="col-md-4" name="internal_tag" label="No. Interno"
                                placeholder="numero interno" type="text" maxlength="64" wire:model="internal_tag" />
                        </div>
                    </fieldset>

                    <hr>

                    <fieldset>
                        <legend class="h5">Descriptivo</legend>
                        <div class="form-row">
                            <x-adminlte-select fgroup-class="col-md-6" name="sex" label="Sexo" wire:model="sex">
                                <x-adminlte-options :options="App\Enums\CattleRaising\Cattle\Sex::options()" />
                            </x-adminlte-select>

                            <x-adminlte-select fgroup-class="col-md-6" name="zootechnical_category"
                                label="Categoria Zootecnica" placeholder="Seleccione una etapa"
                                wire:model="zootechnical_category">
                                <x-adminlte-options :options="App\Enums\CattleRaising\Cattle\ZootechnicalCategory::options()" />
                            </x-adminlte-select>

                            <x-adminlte-select fgroup-class="col-md-6" name="purpose" label="Propósito"
                                placeholder="Seleccione un propósito" wire:model="purpose">
                                <x-adminlte-options :options="App\Enums\CattleRaising\Cattle\Purpose::options()" />
                            </x-adminlte-select>

                            <x-adminlte-select fgroup-class="col-md-6" name="horns_status" label="Estado de Cuernos"
                                placeholder="Seleccione el estado" wire:model="horns_status">
                                <x-adminlte-options :options="App\Enums\CattleRaising\Cattle\HornsStatus::options()" />
                            </x-adminlte-select>

                            <x-adminlte-select fgroup-class="col-md-6" name="conception_method"
                                label="Método de Concepción" wire:model="conception_method">
                                <x-adminlte-options :options="App\Enums\CattleRaising\Cattle\ConceptionMethod::options()" />
                            </x-adminlte-select>
                        </div>
                    </fieldset>

                    <hr>

                    <fieldset>
                        <legend class="h5">Antecedentes</legend>
                        <div class="form-row">
                            <x-form.select-wire-ignore fgroup-class="col-md-12" name="breed_id" label="Raza *"
                                wire:loading.attr='disabled' wire:target='save'>
                            </x-form.select-wire-ignore>

                            <x-form.select-wire-ignore fgroup-class="col-md-6" name="mother_id" label="Madre"
                                wire:loading.attr='disabled' wire:target='save'>
                            </x-form.select-wire-ignore>

                            <x-form.select-wire-ignore fgroup-class="col-md-6" name="father_id" label="Padre"
                                wire:loading.attr='disabled' wire:target='save'>
                            </x-form.select-wire-ignore>

                            <x-adminlte-textarea fgroup-class="col-md-12" name="notes" label="Notas"
                                placeholder="Notas sobre el animal..." rows="3" wire:model="notes" />
                        </div>
                    </fieldset>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <fieldset>
                        <legend class="h5">Nacimiento</legend>
                        <div class="form-row">
                            <x-adminlte-input fgroup-class="col-md-12" name="birthdate" label="Fecha de Nacimiento *"
                                placeholder="fecha" type="date" wire:model="birth_date" />
                        </div>
                    </fieldset>

                    <hr>

                    <x-adminlte-input fgroup-class="col-md-12" name="entry_at" label="Fecha de Ingreso *"
                        placeholder="fecha" type="date" wire:model="entry_date" />
                </div>
            </div>
        </div>

        <div class="col-12 mb-3">
            <x-livewire.loading-button type='submit' label="Guardar cambios" />

            <a href="{{ route('cattle.show', $cattleId) }}" class="btn btn-outline-secondary ml-1">
                Cancelar
            </a>
        </div>
    </form>
</div>

@push('js')
    <script>
        FilePond.registerPlugin(FilePondPluginImagePreview);
        FilePond.registerPlugin(FilePondPluginFileValidateType);

        const urlImage = @json($urlImage);

        document.addEventListener("livewire:initialized", () => {
            let $wire = Livewire.first();

            const pond = FilePond.create(document.getElementById('filepond'), {
                allowImagePreview: true,
                instantUpload: false,
                acceptedFileTypes: ['image/jpeg', 'image/png', 'image/webp'],
                labelIdle: 'Arrastra la imagen o haz clic para subir',
                labelFileTypeNotAllowed: 'Solo se permiten imágenes JPG, PNG o WEBP',
                labelFileProcessing: 'Subiendo...',
                labelFileProcessingComplete: 'Carga completa',
                labelFileProcessingAborted: 'Carga cancelada',
                labelFileProcessingError: 'Error en la carga',
                labelFileRemoveError: 'Error al eliminar',
            });

            if (urlImage) {
                pond.addFile(urlImage);
            }

            pond.setOptions({
                server: {
                    process: (fieldName, file, metadata, load, error, progress, abort) => {
                        $wire.upload('profile_photo', file, load, error, progress)
                    },
                    revert: (filename, load) => {
                        $wire.removeUpload('profile_photo', filename, load)
                    }
                },
            });

            let select2Builder = new LivewireSelect2Builder($wire);

            const breedSelect = select2Builder.selector('#breed_id').wireModel('breed_id')
                .appendConfig({
                    placeholder: 'Seleccionar raza',
                    ajax: {
                        url: "{{ route('lookups.breeds.select2') }}",
                        dataType: 'json',
                        delay: 250,
                        cache: true
                    },
                    templateResult(option) {
                        if (!option.id) return option.text;

                        if (option.text || option.description) {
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

            select2Builder = new LivewireSelect2Builder($wire);

            const motherSelect = select2Builder.selector('#mother_id').wireModel('mother_id')
                .appendConfig({
                    placeholder: 'Seleccionar madre',
                    ajax: {
                        url: "{{ route('lookups.cattle.select2', ['sex' => 'female']) }}",
                        dataType: 'json',
                        delay: 250,
                        cache: true
                    },
                }).build();

            const fatherSelect = select2Builder.selector('#father_id').wireModel('father_id')
                .appendConfig({
                    placeholder: 'Seleccionar padre',
                    ajax: {
                        url: "{{ route('lookups.cattle.select2', ['sex' => 'male']) }}",
                        dataType: 'json',
                        delay: 250,
                        cache: true
                    },
                }).build();


            const breedId = @json($breed_id);
            const breedText = @json($breedText);

            const breedOption = new Option(breedText, breedId, true, true);
            breedSelect.append(breedOption).trigger('change');

            const motherId = @json($mother_id);
            const motherText = @json($motherText);

            if (motherId) {
                const motherOption = new Option(motherText, motherId, true, true);
                motherSelect.append(motherOption).trigger('change');
            }

            const fatherId = @json($father_id);
            const fatherText = @json($fatherText);

            if (fatherId) {
                const fatherOption = new Option(fatherText, fatherId, true, true);
                fatherSelect.append(fatherOption).trigger('change');
            }
        });
    </script>
@endpush
