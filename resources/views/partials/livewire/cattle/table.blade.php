<div class="card mb-3">
    <style>
        th,
        td {
            text-align: center;
            /* Centrar horizontalmente */
            vertical-align: middle;
            /* Centrar verticalmente */
        }
    </style>
    
    <div class="card-body table-responsive p-0">
        <table class="table table-hover table-striped m-0">
            <thead>
                <tr>
                    <th scope="col">id</th>
                    <th scope="col" style="min-width: 200px">Nombre</th>
                    <th scope="col">Arete</th>
                    <th scope="col" style="min-width: 100px">Creado el</th>
                    <th scope="col" style="min-width: 80px;">Ver más</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($cattle as $animal)
                    <tr>
                        <td scope="row">{{ $animal->id }}</td>
                        <td>{{ $animal->name ?? 'Sin datos' }}</td>
                        <td>{{ $animal->ear_tag ?? 'Sin datos' }}</td>
                        <td>{{ $animal->created_at->format('d/m/Y') }}</td>
                        <td onclick="window.location='{{ route('cattle.show', $animal->id) }}'"
                            style="cursor: pointer;">
                            <i class="fa-solid fa-chevron-right"></i>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">No se encontraron resultados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
