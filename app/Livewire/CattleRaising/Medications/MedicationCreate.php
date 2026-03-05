<?php

namespace App\Livewire\CattleRaising\Medications;

use App\Models\CattleRaising\Medication;
use App\Traits\SweetAlert2\FlashToast;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Component;

class MedicationCreate extends Component
{
    use FlashToast;

    public string $name;
    public ?string $therapeutic_use;
    public ?string $active_ingredient;
    public ?string $route_of_administration;

    public function render(): View
    {
        return view('livewire.cattle-raising.medications.medication-create');
    }

    public function save(): void
    {
        $validated = $this->validate([
            'name'                    => ['required', 'string', 'max:255', Rule::unique('medications', 'name')],
            'therapeutic_use'         => ['nullable', 'string', 'max:2000'],
            'active_ingredient'       => ['nullable', 'string', 'max:2000'],
            'route_of_administration' => ['nullable', 'string', 'max:255'],
        ]);

        $medication = Medication::create($validated);

        $this->flashToastSuccess('Medicamento registrado.');
        redirect()->route('medications.edit', $medication->id);
    }
}
