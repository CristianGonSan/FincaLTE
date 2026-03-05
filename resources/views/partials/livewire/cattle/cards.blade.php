<div class="row">
    @forelse ($cattle as $animal)
        <div class="col-md-3 col-sm-4" wire:key='animal-{{ $animal->id }}'>
            <a href="{{ route('cattle.show', $animal->id) }}" class="text-decoration-none text-dark">
                <div class="card card-hover" style="cursor: pointer">
                    @if ($url = $animal->getProfilePhotoUrl('thumb'))
                        <img class="card-img-top" src="{{ $url }}"
                            alt="Foto de {{ $animal->name }}">
                    @else
                        <img class="card-img-top" src="{{ asset('img/logo/logo-small.png') }}" alt="Imagen por defecto">
                    @endif

                    <ul class="list-group list-group-flush">
                        <li class="list-group-item py-1">
                            <div class="row">
                                <div class="col-6">
                                    <small class="text-muted">Arete</small><br>
                                    {{ $animal->ear_tag ?? 'N/A' }}
                                </div>
                                <div class="col-6">
                                    <small class="text-muted">No. Interno</small><br>
                                    {{ $animal->internal_tag ?? 'N/A' }}
                                </div>
                            </div>
                        </li>

                        <li class="list-group-item py-1">
                            {{ $animal->name ?? 'Sin nombre.' }}
                        </li>
                        <li class="list-group-item py-1 d-flex justify-content-between">
                            <div>
                                {{ $animal->breed?->name ?? 'Sin raza' }}
                            </div>
                            <div>
                                {{ $animal->isMale() ? 'Macho' : 'Hembra' }}
                            </div>
                        </li>
                        <li class="list-group-item py-1 d-flex justify-content-between">
                            <div>{{ number_format($animal->current_weight, 0) ?? 'N/A' }} kg</div>
                            <div>{{ $animal->getAge() }}</div>
                        </li>
                    </ul>
                    <div class="card-footer py-1">
                    </div>
                </div>
            </a>
        </div>
    @empty
        <div class="col-12">
            <div class="card p-3">
                No hay regitros.
            </div>
        </div>
    @endforelse
</div>
