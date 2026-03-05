<div>
    <div class="content-header px-0">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
                <li class="breadcrumb-item"><a href="{{ route('collaborators.index') }}">Colaboradores</a></li>
                <li class="breadcrumb-item active">{{ $collaborator->id }}</li>
                <li class="breadcrumb-item active">Editar</li>
            </ol>
        </nav>
    </div>

    <h1 class="h4">{{ $collaborator->name }}</h1>

    <div class="row">
        <div class="col-md-8">
            <form wire:submit.prevent="save">
                <div class="card" wire:key='form'>
                    <div class="card-body form-row">
                        <x-adminlte-input fgroup-class="col-md-12" name="name" label="Nombre completo *"
                            placeholder="Nombre del colaborador" type="text" maxlength="255" wire:model='name'
                            required autofocus />

                        <x-adminlte-input fgroup-class="col-md-6" name="role" label="Rol"
                            placeholder="Ej: Veterinario, Administrador" type="text" maxlength="255"
                            wire:model='role' />

                        <x-adminlte-input fgroup-class="col-md-6" name="organization" label="Organización"
                            placeholder="Nombre de la organización" type="text" maxlength="255"
                            wire:model='organization' />

                        <x-adminlte-input fgroup-class="col-md-6" name="email" label="Email"
                            placeholder="correo@ejemplo.com" type="email" maxlength="255" wire:model='email' />

                        <x-adminlte-input fgroup-class="col-md-6" name="phone" label="Teléfono"
                            placeholder="Ej: +54 9 11 1234-5678" type="text" maxlength="20" wire:model='phone' />
                    </div>
                </div>

                <div class="mb-3">
                    <x-livewire.loading-button type='submit' label="Guardar cambios" />

                    <a href="{{ route('collaborators.index') }}" class="btn btn-outline-secondary ml-1">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Creado:</span>
                        <span>{{ $collaborator->created_at->diffForHumans() }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Actualizado:</span>
                        <span>{{ $collaborator->updated_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
            <div class="md-3">
                @if ($collaborator->isEnabled())
                    <x-livewire.loading-button label="Habilitado" theme="outline-success" icon="toggle-on"
                        wire:click="toggleEnabled" wire:target="toggleEnabled"
                        wire:swal-confirm="¿Deshabilitar Colaborador?" />
                @else
                    <x-livewire.loading-button label="Deshabilitado" theme="outline-secondary" icon="toggle-off"
                        wire:click="toggleEnabled" wire:target="toggleEnabled"
                        wire:swal-confirm="¿Habilitar Colaborador?" />
                @endif

                <x-livewire.loading-button label="Eliminar" theme="outline-danger" class="ml-1" icon="trash"
                    wire:click="delete" wire:target="delete" wire:swal-confirm="¿Eliminar Colaborador?"
                    swal-icon="warning" />
            </div>
        </div>
    </div>
</div>
