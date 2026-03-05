<div>
    <div class="content-header px-0">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Usuarios</a></li>
                <li class="breadcrumb-item active">Crear</li>
            </ol>
        </nav>
    </div>

    <h1 class="h4">Crear Usuario</h1>

    <form wire:submit.prevent="save">
        <div class="card">
            <div class="card-body form-row">
                <x-adminlte-input fgroup-class="col-md-6" name="name" label="Nombre *"
                    placeholder="Escribe el nombre completo" type="text" maxlength="255" wire:model="name" required
                    autofocus />

                <x-adminlte-input fgroup-class="col-md-6" name="email" label="Correo electrónico *"
                    placeholder="ejemplo@gmail.com" type="email" maxlength="191" wire:model="email" required />

                <x-form.select-wire-ignore fgroup-class="col-12" name="roles" label="Roles"
                    wire:loading.attr='disabled' wire:target='save' multiple>
                    <x-adminlte-options :options="$roles" />
                </x-form.select-wire-ignore>

                <x-adminlte-input fgroup-class="col-md-6" class="show-p" name="password" label="Contraseña *"
                    placeholder="Mínimo 8 caracteres" type="password" maxlength="64" wire:model="password" required />

                <x-adminlte-input fgroup-class="col-md-6" class="show-p" name="password_confirmation"
                    label="Confirmar Contraseña *" placeholder="Repetir contraseña" type="password" maxlength="64"
                    wire:model="password_confirmation" required />

                <div class="col-12 mb-0">
                    <div class="icheck-primary">
                        <input type="checkbox" id="show_passwords" wire:model="showPasswords">
                        <label for="show_passwords">Mostrar contraseñas</label>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-3">
            <x-livewire.loading-button type='submit' label="Guardar" />

            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary ml-1">
                Cancelar
            </a>
        </div>
    </form>
</div>

@push('js')
    <script>
        document.addEventListener("livewire:initialized", () => {
            let $wire = Livewire.first();

            roles = $('#roles').select2({
                placeholder: 'Seleccione los roles...',
                theme: 'bootstrap4',
                allowClear: true,
                language: 'es',
                dropdownAutoWidth: true,
                width: 'resolve'
            });

            roles.on('change', function(e) {
                const value = $(this).val();
                $wire.set('selectedRoles', value, false);
            });
        });
    </script>
@endpush
