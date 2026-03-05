<?php

namespace App\Livewire\CattleRaising\Breeds;

use App\Models\CattleRaising\Breed;
use App\Traits\SweetAlert2\FlashToast;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Component;

class BreedCreate extends Component
{
    use FlashToast;

    public string $name;
    public ?string $description;


    public function render(): View
    {
        return view('livewire.cattle-raising.breeds.breed-create');
    }

    public function save(): void
    {
        $validated = $this->validate([
            'name'          => ['required', 'string', 'max:128', Rule::unique('breeds', 'name')],
            'description'   => ['nullable', 'string', 'max:2000']
        ]);

        $breed = Breed::create($validated);

        $this->flashToastSuccess('Raza registrada.');
        redirect()->route('breeds.edit', $breed->id);
    }
}
