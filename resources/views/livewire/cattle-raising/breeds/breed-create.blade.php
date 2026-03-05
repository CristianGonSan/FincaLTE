<div>
    <div class="content-header px-0">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
                <li class="breadcrumb-item"><a href="{{ route('breeds.index') }}">Razas</a></li>
                <li class="breadcrumb-item active">Crear</li>
            </ol>
        </nav>
    </div>

    <h1 class="h4">Crear Raza</h1>

    <form wire:submit.prevent="save">
        <div class="card">
            <div class="card-body">
                <x-adminlte-input name="name" label="Nombre *" placeholder="Nombre de la raza" type="text"
                    maxlength="128" wire:model='name' required autofocus />

                <x-adminlte-textarea name="description" label="Descripción" placeholder="Inserte una descripción..."
                    rows="5" maxlength="2000" wire:model='description' />
            </div>
        </div>

        <div class="mb-3">
            <x-livewire.loading-button type='submit' label="Guardar" />

            <a href="{{ route('breeds.index') }}" class="btn btn-outline-secondary ml-1">
                Cancelar
            </a>
        </div>
    </form>
</div>
