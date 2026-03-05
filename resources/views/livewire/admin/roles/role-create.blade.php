<div>
    <div class="content-header px-0">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.roles.index') }}">Roles</a></li>
                <li class="breadcrumb-item active">Crear</li>
            </ol>
        </nav>
    </div>

    <h1 class="h4">Crear Rol</h1>

    <form wire:submit.prevent="save">
        <div class="card">
            <div class="card-body">
                <x-adminlte-input name="name" label="Nombre *" placeholder="Nombre del rol" type="text"
                    maxlength="64" wire:model="name" required autofocus />

                <x-form.select-wire-ignore name="permissions" label="Permisos" wire:loading.attr='disabled'
                    wire:target='save' multiple>
                    <x-adminlte-options :options="$permissions" :selected="$selectedPermissions" />
                </x-form.select-wire-ignore>
            </div>

        </div>
        <div class="mb-3">
            <x-livewire.loading-button type='submit' label="Guardar" />

            <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary ml-1">
                Cancelar
            </a>
        </div>
    </form>
</div>

@push('js')
    <script>
        document.addEventListener("livewire:initialized", () => {
            let $wire = Livewire.first();

            roles = $('#permissions').select2({
                placeholder: 'Seleccione los permisos...',
                theme: 'bootstrap4',
                allowClear: true,
                language: 'es',
                dropdownAutoWidth: true,
                width: 'resolve'
            });

            roles.on('change', function(e) {
                const value = $(this).val();
                $wire.set('selectedPermissions', value, false);
            });
        });
    </script>
@endpush
