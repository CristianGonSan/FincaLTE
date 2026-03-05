<div>
    <div class="content-header px-0">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
                <li class="breadcrumb-item"><a href="{{ route('medications.index') }}">Medicamentos</a></li>
                <li class="breadcrumb-item active">Crear</li>
            </ol>
        </nav>
    </div>

    <h1 class="h4">Crear Medicamento</h1>

    <form wire:submit.prevent="save">
        <div class="card">
            <div class="card-body">
                <x-adminlte-input name="name" label="Nombre *" placeholder="Nombre del medicamento" type="text"
                    maxlength="255" wire:model='name' required autofocus />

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
            <x-livewire.loading-button type='submit' label="Guardar" />

            <a href="{{ route('medications.index') }}" class="btn btn-outline-secondary ml-1">
                Cancelar
            </a>
        </div>
    </form>
</div>
