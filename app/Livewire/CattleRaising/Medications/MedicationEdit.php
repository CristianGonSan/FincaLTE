<?php

namespace App\Livewire\CattleRaising\Medications;

use App\Models\CattleRaising\Medication;
use Livewire\Component;
use App\Traits\SweetAlert2\FlashToast;
use App\Traits\SweetAlert2\Livewire\Toast;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;

class MedicationEdit extends Component
{
    use Toast, FlashToast;

    public int $medicationId;

    public string $name;
    public ?string $therapeutic_use;
    public ?string $active_ingredient;
    public ?string $route_of_administration;



    public function mount(int $medicationId): void
    {
        $this->medicationId             = $medicationId;
        $medication                     = $this->medication();

        $this->name                     = $medication->name;
        $this->therapeutic_use          = $medication->therapeutic_use;
        $this->active_ingredient        = $medication->active_ingredient;
        $this->route_of_administration  = $medication->route_of_administration;
    }

    public function render(): View
    {
        $medication = $this->medication();
        return view('livewire.cattle-raising.medications.medication-edit', [
            'medication' => $medication
        ]);
    }

    public function save(): void
    {
        $validated = $this->validate([
            'name'                    => ['required', 'string', 'max:255', Rule::unique('medications', 'name')->ignore($this->medicationId)],
            'therapeutic_use'         => ['nullable', 'string', 'max:2000'],
            'active_ingredient'       => ['nullable', 'string', 'max:2000'],
            'route_of_administration' => ['nullable', 'string', 'max:255'],
        ]);

        Medication::findOrFail($this->medicationId)->update($validated);

        $this->toastSuccess('Información actualizada.');
    }

    public function toggleEnabled(): void
    {
        $medication = $this->medication();

        $this->toastSuccess(
            $medication->toggleEnabled() ?
                'Medicamento habilitado' :
                'Medicamento deshabilitado'
        );
    }

    public function delete(): void
    {
        $this->medication()->delete();
        $this->flashToastSuccess('Medicamento eliminado.');
        redirect()->route('medications.index');
    }

    private function medication(): Medication
    {
        if ($this->medication == null) {
            $this->medication = Medication::findOrFail($this->medicationId);
        }

        return $this->medication;
    }

    private ?Medication $medication = null;
}
