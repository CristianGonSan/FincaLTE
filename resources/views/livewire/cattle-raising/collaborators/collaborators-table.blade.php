<x-card-table :pagination="$collaborators">
    <x-slot:header>
        <x-livewire.table.search-pane />
    </x-slot:header>

    {{ $this->thead() }}

    <tbody>
        @forelse($collaborators as $collaborator)
            <tr wire:key="collaborator-{{ $collaborator->id }}">
                <td class="text-center">{{ $collaborator->id }}</td>
                <td>{{ $collaborator->name }}</td>
                <td>{{ $collaborator->email ?? 'S/N' }}</td>
                <td>{{ $collaborator->phone ?? 'S/N' }}</td>
                <td class="text-center">
                    <i class="{{ $collaborator->getEnabledIconClass() }}"></i>
                </td>
                <td class="text-center">
                    <a href="{{ route('collaborators.edit', $collaborator->id) }}" class="d-block text-reset">
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center text-muted">No se encontraron resultados.</td>
            </tr>
        @endforelse
    </tbody>
</x-card-table>
