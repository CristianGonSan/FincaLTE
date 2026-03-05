<div>
    <div class="content-header px-0">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
                <li class="breadcrumb-item"><a href="{{ route('medications.index') }}">Medicamentos</a></li>
                <li class="breadcrumb-item active">{{ $medication->id }}</li>
                <li class="breadcrumb-item active">Editar</li>
            </ol>
        </nav>
    </div>

    <h1 class="h4">{{ $medication->name }}</h1>

    <div class="row">
        <div class="col-md-8">
            <form wire:submit.prevent="save">
                <div class="card" wire:key='form'>
                    <div class="card-body">
                        <x-adminlte-input name="name" label="Nombre *" placeholder="Nombre del medicamento"
                            type="text" maxlength="255" wire:model='name' required autofocus />

                        <x-adminlte-textarea name="therapeutic_use" label="Uso terapéutico"
                            placeholder="Ejemplo: Analgésico, Antiinflamatorio..." rows="3" maxlength="2000"
                            wire:model='therapeutic_use' />

                        <x-adminlte-textarea name="active_ingredient" label="Ingrediente activo"
                            placeholder="Ejemplo: Paracetamol, Ibuprofeno..." rows="3" maxlength="2000"
                            wire:model='active_ingredient' />

                        <x-adminlte-input name="route_of_administration" label="Vía de administración"
                            placeholder="Ejemplo: Oral, Intramuscular, Intravenosa..." type="text" maxlength="255"
                            wire:model='route_of_administration' />
                    </div>
                </div>
                <div class="mb-3">
                    <x-livewire.loading-button type='submit' label="Guardar cambios" />

                    <a href="{{ route('medications.index') }}" class="btn btn-outline-secondary ml-1">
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
                        <span>{{ $medication->created_at->diffForHumans() }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Actualizado:</span>
                        <span>{{ $medication->updated_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
            <div class="mb-3">
                @if ($medication->isEnabled())
                    <x-livewire.loading-button label="Habilitado" theme="outline-success" icon="toggle-on"
                        wire:click="toggleEnabled" wire:target="toggleEnabled"
                        wire:swal-confirm="¿Deshabilitar Medicamento?" />
                @else
                    <x-livewire.loading-button label="Deshabilitado" theme="outline-secondary" icon="toggle-off"
                        wire:click="toggleEnabled" wire:target="toggleEnabled"
                        wire:swal-confirm="¿Habilitar Medicamento?" />
                @endif

                <x-livewire.loading-button label="Eliminar" theme="outline-danger" class="ml-1" icon="trash"
                    wire:click="delete" wire:target="delete" wire:swal-confirm="¿Eliminar Medicamento?"
                    swal-icon="warning" />
            </div>
        </div>
    </div>
</div>
