<div class="card">
    <div class="card-header border-0 pb-2 row">
        <!-- Selector de cantidad de registros por página -->
        <div class="col-md-4 mb-1">
            <div class="input-group">
                <div class="input-group-prepend">
                    <label class="input-group-text" for="perPageSelect">Por página</label>
                </div>
                <select class="custom-select" id="perPageSelect" wire:model="perPage" wire:change="search"
                    aria-label="Cantidad de registros por página">
                    <option value="10">10 registros</option>
                    <option value="20">20 registros</option>
                    <option value="30">30 registros</option>
                    <option value="50">50 registros</option>
                </select>
            </div>
        </div>

        <!-- Buscador -->
        <div class="col-md-8 col-12 mb-1">
            <div class="input-group">
                <input type="text" id="searchTerm" name="searchTerm" wire:model="searchTerm"
                    wire:keydown.enter="search" class="form-control" placeholder="Presiona Enter para buscar..."
                    aria-label="Campo de búsqueda">
                <div class="input-group-append">
                    <button wire:click="search" class="btn btn-outline-primary" type="button">
                        <i class="fa-solid fa-magnifying-glass" wire:loading.remove wire:target='search'></i>
                        <i class="fas fa-spinner fa-spin" wire:loading wire:target='search'></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla -->
    <div class="card-body table-responsive p-0">
        <table class="table table-hover table-striped m-0">
            <thead>
                <tr class="text-nowrap">
                    <th scope="col" style="width: 1%; text-align: center; cursor: pointer"
                        wire:click="setOrderBy('id')">
                        ID
                        @if ($orderBy == 'id')
                            @if ($orderDirection == 'desc')
                                <i class="fas fa-sort-down ml-1"></i>
                            @else
                                <i class="fas fa-sort-up ml-1"></i>
                            @endif
                        @else
                            <i class="fas fa-sort ml-1 text-muted"></i>
                        @endif
                    </th>
                    <th scope="col" style="cursor: pointer" wire:click="setOrderBy('name')">
                        Nombre
                        @if ($orderBy == 'name')
                            @if ($orderDirection == 'desc')
                                <i class="fas fa-sort-down ml-1"></i>
                            @else
                                <i class="fas fa-sort-up ml-1"></i>
                            @endif
                        @else
                            <i class="fas fa-sort ml-1 text-muted"></i>
                        @endif
                    </th>
                    <th scope="col" class="text-nowrap" style="text-align: center;">Ver más</th>
                </tr>
            </thead>
            <tbody>
                @forelse($roles as $rol)
                    <tr wire:key="rol-{{ $rol->id }}">
                        <td scope="row" style="text-align: center;">{{ $rol->id }}</td>
                        <td>{{ $rol->name }}</td>
                        <td style="text-align: center;">
                            <a href="{{ route('admin.roles.edit', $rol->id) }}" class="d-block text-reset">
                                <i class="fa-solid fa-chevron-right"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">No se encontraron resultados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Paginación -->
    <div class="card-footer border-0 pb-0">
        {{ $roles->links() }}
    </div>
</div>
