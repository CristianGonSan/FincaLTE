<?php

namespace App\Livewire\CattleRaising\Breeds;

use App\Models\CattleRaising\Breed;
use Livewire\WithPagination;
use Livewire\Component;
use App\Traits\SweetAlert2\FlashToast;
use App\Traits\SweetAlert2\Livewire\Toast;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BreedEdit extends Component
{
    use WithPagination;
    use Toast, FlashToast;

    public int $breedId;
    public string $name;
    public ?string $description;



    public function mount(int $breedId): void
    {
        $this->breedId      = $breedId;

        $breed              = $this->breed();
        $this->name         = $breed->name;
        $this->description  = $breed->description;
    }

    public function render(): View
    {
        $breed = $this->breed();

        return view('livewire.cattle-raising.breeds.breed-edit', [
            'breed'     => $breed
        ]);
    }

    public function save(): void
    {
        $validated = $this->validate([
            'name'          => ['required', 'string', 'max:128', Rule::unique('breeds', 'name')->ignore($this->breedId)],
            'description'   => ['nullable', 'string', 'max:2000'],
        ]);

        $this->breed()->update($validated);

        $this->toastSuccess('Información actualizada.');
    }

    public function toggleEnabled(): void
    {
        $breed = $this->breed();

        $this->toastSuccess(
            $breed->toggleEnabled() ?
                'Raza habilitada' :
                'Raza deshabilitada'
        );
    }

    public function delete(): void
    {
        $this->breed()->delete();
        $this->flashToastSuccess('Raza eliminada.');
        redirect()->route('breeds.index');
    }

    private function breed(): Breed
    {
        if ($this->breed == null) {
            $this->breed = Breed::findOrFail($this->breedId);
        }

        return $this->breed;
    }

    private ?Breed $breed = null;
}
