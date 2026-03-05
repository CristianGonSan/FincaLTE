<x-card-table :pagination="$breeds">
    <x-slot:header>
        <x-livewire.table.search-pane />
    </x-slot:header>

    {{ $this->thead() }}

    <tbody>
        @forelse($breeds as $breed)
            <tr wire:key="breed-{{ $breed->id }}">
                <td class="text-center">{{ $breed->id }}</td>
                <td>{{ $breed->name }}</td>
                <td>{{ $breed->mediumText('description') }}</td>
                <td class="text-center">
                    <i class="{{ $breed->getEnabledIconClass() }}"></i>
                </td>
                <td class="text-center">
                    <a href="{{ route('breeds.edit', $breed->id) }}" class="d-block text-reset">
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-center text-muted">No se encontraron resultados.</td>
            </tr>
        @endforelse
    </tbody>
</x-card-table>
