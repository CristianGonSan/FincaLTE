<?php

namespace App\Livewire\CattleRaising\Collaborators;

use App\Models\CattleRaising\Collaborator;
use App\Traits\SweetAlert2\FlashToast;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Component;

class CollaboratorCreate extends Component
{
    use FlashToast;

    public string $name;
    public ?string $role;
    public ?string $organization;
    public ?string $phone;
    public ?string $email;



    public function render(): View
    {
        return view('livewire.cattle-raising.collaborators.collaborator-create');
    }

    public function save(): void
    {
        $validated = $this->validate([
            'name'          => ['required', 'string', 'max:255', Rule::unique('collaborators')],
            'role'          => ['nullable', 'string', 'max:255'],
            'organization'  => ['nullable', 'string', 'max:255'],
            'email'         => ['nullable', 'email', 'max:255'],
            'phone'         => ['nullable', 'string', 'max:20'],
        ]);

        $collaborator = Collaborator::create($validated);

        $this->flashToastSuccess('Colaborador registrado.');
        redirect()->route('collaborators.edit', $collaborator->id);
    }
}
