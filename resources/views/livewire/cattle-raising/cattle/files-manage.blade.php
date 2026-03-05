<div class="row">
    <div class="col-md-4 col-sm-5 col-12 mb-1">
        <div class="input-group">
            <div class="input-group-prepend">
                <label class="input-group-text" for="perPageSelect">Por página</label>
            </div>
            <select class="custom-select" id="perPageSelect" wire:model="perPage" wire:change="search"
                aria-label="Cantidad de registros por página">
                <option value="12">12 registros</option>
                <option value="24">24 registros</option>
                <option value="36">36 registros</option>
                <option value="48">48 registros</option>
                <option value="60">60 registros</option>
            </select>
        </div>
    </div>

    <!-- Buscador -->
    <div class="col-md-7 col-sm-6 col-10 mb-1">
        <div class="input-group">
            <input type="text" id="searchTerm" name="searchTerm" wire:model="searchTerm" wire:keydown.enter="search"
                class="form-control" placeholder="Presiona Enter para buscar..." aria-label="Campo de búsqueda">
            <div class="input-group-append">
                <button wire:click="search" class="btn btn-outline-primary" type="button">
                    <i class="fa-solid fa-magnifying-glass" wire:loading.remove wire:target='search'></i>
                    <i class="fas fa-spinner fa-spin" wire:loading wire:target='search'></i>
                </button>
            </div>
        </div>
    </div>

    <div class="col-md-1 col-sm-1 col-2">
        <button class="btn btn-outline-primary w-100" data-toggle="collapse" data-target="#uploadPanel"
            aria-expanded="true" aria-controls="uploadPanel">
            <i class="fas fa-plus"></i>
        </button>
    </div>

    <!-- Panel Collapse con FilePond -->
    <div class="col-12 mb-3" wire:ignore>
        <div class="collapse" id="uploadPanel">
            <div class="card mt-3 mb-0">
                <div class="card-body">
                    <form id="filepondForm" wire:submit.prevent='save'>
                        <div>
                            <input type="file" name="filepond" id="filepondFile" multiple x-init="initFilepond"
                                data-allow-reorder="true" />
                        </div>
                        <div>
                            <button type="submit" class="btn btn-outline-primary">
                                <i class="fa-solid fa-save mr-1"></i> Guardar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Columna de documentos en tarjetas -->
    <div class="col-12">
        <div class="row">
            @forelse ($files as $file)
                <div class="col-sm-6" wire:key='file-{{ $file->id }}'>
                    <div class="card">
                        <div class="card-body d-flex flex-column p-3">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas {{ $file->icon }} text-info fa-lg mr-2"></i>
                                <h6 class="mb-0 text-truncate font-weight-bold" title="{{ $file->file_name }}">
                                    {{ $file->file_name }}</h6>
                                <div class="ml-auto">
                                    <div class="dropdown">
                                        <button class="btn btn-sm" type="button" id="dropdownMenu_{{ $file->id }}"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-right"
                                            aria-labelledby="dropdownMenu_{{ $file->id }}">
                                            <a class="dropdown-item" href="{{ route('media.show', $file->id) }}"
                                                target="_blank">
                                                Ver
                                            </a>
                                            <a class="dropdown-item" href="{{ route('media.download', $file->id) }}">
                                                Descargar
                                            </a>
                                            <button class="dropdown-item text-danger"
                                                wire:click='delete({{ $file->id }})'
                                                wire:swal-confirm="¿Eliminar Archivo?" swal-icon="warning">
                                                Eliminar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <small class="text-muted mt-auto">Subido: {{ $file->created_at->diffForHumans() }}</small>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <i class="fas fa-exclamation-circle mr-1"></i> No hay archivos.
                        </div>
                    </div>
                </div>
            @endforelse
        </div>

        <div>
            {{ $files->links() }}
        </div>
    </div>
</div>


@script
    <script>
        window.initFilepond = function() {
            window.pond = FilePond.create(document.querySelector('#filepondFile'), {
                allowImagePreview: true,
                dataAllowReorder: true,
                allowMultiple: true,
                maxFiles: 5,
                labelIdle: 'Arrastra tus archivos o haz clic para subir. Hasta 5 archvios a la vez. Max 10MB por archivo.',
                labelFileProcessing: 'Subiendo...',
                labelFileProcessingComplete: 'Carga completa',
                labelFileProcessingAborted: 'Carga cancelada',
                labelFileProcessingError: 'Error en la carga',
                labelFileRemoveError: 'Error al eliminar',
                server: {
                    process: (fieldName, file, metadata, load, error, progress, abort) => {
                        const upload = $wire.upload("uploadFiles", file, load, error, progress, abort);
                        return upload;
                    },
                    revert: (filename, load) => {
                        $wire.removeUpload('uploadFiles', filename, load);
                        load();
                    }
                }
            });
        }

        Livewire.on('clearFiles', function() {
            if (window.pond) {
                window.pond.removeFiles();
            }
        })
    </script>
@endscript
