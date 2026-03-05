{{-- Este partial requiere que el componente use el trait WithPersistentListState --}}

@props([
    'column', // Nombre de la columna en la BD (ej: 'id', 'name', 'description')
    'label', // Texto a mostrar en la columna
    'align' => 'left', // Alineación opcional (left, center, right)
    'width' => null, // Ancho opcional
])

<th scope="col" class="text-{{ $align }}" style="{{ $width ? "width: $width;" : '' }}; cursor: pointer"
    wire:click="toggleSortDirection('{{ $column }}')">
    {{ $label }}

    <i class="{{ $this->checkColumnState($column, 'fas fa-sort ml-1 text-muted', 'fas fa-sort-up ml-1', 'fas fa-sort-down ml-1') }}">
    </i>
</th>
