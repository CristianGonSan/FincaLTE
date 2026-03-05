<x-card-table :pagination="$medications">
    <x-slot:header>
        <x-livewire.table.search-pane />
    </x-slot:header>

    {{ $this->thead() }}

    <tbody>
        @forelse($medications as $medication)
            <tr wire:key="medication-{{ $medication->id }}">
                <td class="text-center">{{ $medication->id }}</td>
                <td>{{ $medication->name }}</td>
                <td class="hide-long-text">
                    {{ $medication->mediumText('therapeutic_use') }}</td>
                <td class="text-center">
                    <i class="{{ $medication->getEnabledIconClass() }}"></i>
                </td>
                <td class="text-center">
                    <a href="{{ route('medications.edit', $medication->id) }}" class="d-block text-reset">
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
</x-card-table>
