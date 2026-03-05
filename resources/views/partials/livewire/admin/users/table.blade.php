<div class="card">
    @include('partials.livewire.table.search-header')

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
                    <th scope="col" style="cursor: pointer" wire:click="setOrderBy('email')">
                        Email
                        @if ($orderBy == 'email')
                            @if ($orderDirection == 'desc')
                                <i class="fas fa-sort-down ml-1"></i>
                            @else
                                <i class="fas fa-sort-up ml-1"></i>
                            @endif
                        @else
                            <i class="fas fa-sort ml-1 text-muted"></i>
                        @endif
                    </th>
                    <th scope="col" style="text-align: center;">Activo</th>
                    <th scope="col" class="text-nowrap" style="text-align: center;">Ver más</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr wire:key="user-{{ $user->id }}">
                        <td scope="row" style="text-align: center;">{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td style="text-align: center;">
                            @if ($user->isEnabled())
                                <i class="fa-solid fa-circle-check text-success"></i>
                            @else
                                <i class="fa-solid fa-circle-xmark text-secondary"></i>
                            @endif
                        </td>
                        <td style="text-align: center;">
                            <a href="{{ route('admin.users.edit', $user->id) }}" class="d-block text-reset">
                                <i class="fa-solid fa-chevron-right"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">No se encontraron resultados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Paginación -->
    <div class="card-footer border-0 pb-0">
        {{ $users->links() }}
    </div>
</div>
