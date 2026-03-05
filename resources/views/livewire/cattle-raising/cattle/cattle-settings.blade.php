<div>
    <div class="h4">Ajustes del registro</div>
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between">
                <span class="text-muted">Creado:</span>
                <span>{{ $cattle->created_at->diffForHumans() }}</span>
            </div>
            <div class="d-flex justify-content-between">
                <span class="text-muted">Actualizado:</span>
                <span>{{ $cattle->updated_at->diffForHumans() }}</span>
            </div>
        </div>
    </div>
    <div class="mb-3">
        <a href="{{ route('cattle.edit', $cattleId) }}" class="btn btn-outline-warning mr-1">
            <i class="fas fa-fw fa-edit"></i> Editar
        </a>
        @if ($cattle->isEnabled())
            <x-livewire.loading-button label="Habilitado" theme="outline-success" icon="toggle-on"
                wire:click="toggleEnabled" wire:target="toggleEnabled" wire:swal-confirm="¿Deshabilitar Ejemplar?" />
        @else
            <x-livewire.loading-button label="Deshabilitado" theme="outline-secondary" icon="toggle-off"
                wire:click="toggleEnabled" wire:target="toggleEnabled" wire:swal-confirm="¿Habilitar Ejemplar?" />
        @endif

        <x-livewire.loading-button label="Eliminar" theme="outline-danger" class="ml-1" icon="trash"
            wire:click="delete" wire:target="delete" wire:swal-confirm="¿Eliminar Ejemplar?" swal-icon="warning" />
    </div>
</div>
