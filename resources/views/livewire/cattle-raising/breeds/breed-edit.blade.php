<div>
    <div class="content-header px-0">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
                <li class="breadcrumb-item"><a href="{{ route('breeds.index') }}">Razas</a></li>
                <li class="breadcrumb-item active">{{ $breed->id }}</li>
                <li class="breadcrumb-item active">Editar</li>
            </ol>
        </nav>
    </div>

    <h1 class="h4">{{ $breed->name }}</h1>

    <div class="row">
        <div class="col-md-8">
            <form wire:submit.prevent="save">
                <div class="card">
                    <div class="card-body">
                        <x-adminlte-input name="name" label="Nombre *" placeholder="Nombre" type="text"
                            maxlength="128" wire:model="name" required autofocus />

                        <x-adminlte-textarea name="description" label="Descripción"
                            placeholder="Inserte una description..." rows=3 maxlength="2000" wire:model="description">
                        </x-adminlte-textarea>
                    </div>
                </div>

                <div class="mb-3">
                    <x-livewire.loading-button type='submit' label="Guardar cambios" />

                    <a href="{{ route('breeds.index') }}" class="btn btn-outline-secondary ml-1">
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
                        <span>{{ $breed->created_at->diffForHumans() }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Actualizado:</span>
                        <span>{{ $breed->updated_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
            <div class="mb-3">
                @if ($breed->isEnabled())
                    <x-livewire.loading-button label="Habilitado" theme="outline-success" icon="toggle-on"
                        wire:click="toggleEnabled" wire:target="toggleEnabled"
                        wire:swal-confirm="¿Deshabilitar Raza?" />
                @else
                    <x-livewire.loading-button label="Deshabilitado" theme="outline-secondary" icon="toggle-off"
                        wire:click="toggleEnabled" wire:target="toggleEnabled" wire:swal-confirm="¿Habilitar Raza?" />
                @endif

                <x-livewire.loading-button label="Eliminar" theme="outline-danger" class="ml-1" icon="trash"
                    wire:click="delete" wire:target="delete" wire:swal-confirm="¿Eliminar Raza?" swal-icon="warning" />
            </div>
        </div>
    </div>
</div>
