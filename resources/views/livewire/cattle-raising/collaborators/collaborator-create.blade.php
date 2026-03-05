<div>
    <div class="content-header px-0">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
                <li class="breadcrumb-item"><a href="{{ route('collaborators.index') }}">Colaboradores</a></li>
                <li class="breadcrumb-item active">Crear</li>
            </ol>
        </nav>
    </div>

    <h1 class="h4">Crear Colaborador</h1>

    <form wire:submit.prevent="save">
        <div class="card">
            <div class="card-body form-row">
                <x-adminlte-input fgroup-class="col-md-12" name="name" label="Nombre completo *"
                    placeholder="Nombre del colaborador" type="text" maxlength="255" wire:model='name' required
                    autofocus />

                <x-adminlte-input fgroup-class="col-md-6" name="role" label="Rol"
                    placeholder="Ejemplo: Veterinario, Administrador..." type="text" maxlength="255"
                    wire:model='role' />

                <x-adminlte-input fgroup-class="col-md-6" name="organization" label="Organización"
                    placeholder="Nombre de la organización" type="text" maxlength="255" wire:model='organization' />

                <x-adminlte-input fgroup-class="col-md-6" name="email" label="Correo electrónico"
                    placeholder="ejemplo@correo.com" type="email" maxlength="255" wire:model='email' />

                <x-adminlte-input fgroup-class="col-md-6" name="phone" label="Teléfono"
                    placeholder="Ej: +54 9 11 1234-5678" type="text" maxlength="20" wire:model='phone' />
            </div>
        </div>

        <div class="mb-3">
            <x-livewire.loading-button type='submit' label="Guardar" />

            <a href="{{ route('collaborators.index') }}" class="btn btn-outline-secondary ml-1">
                Cancelar
            </a>
        </div>
    </form>
</div>
