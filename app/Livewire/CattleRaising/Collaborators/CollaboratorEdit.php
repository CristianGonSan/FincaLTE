<?php

namespace App\Livewire\CattleRaising\Collaborators;

use App\Models\CattleRaising\Collaborator;
use Livewire\Component;
use App\Traits\SweetAlert2\FlashToast;
use App\Traits\SweetAlert2\Livewire\Toast;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;

class CollaboratorEdit extends Component
{
    use Toast, FlashToast;

    public int $collaboratorId;

    public string $name;
    public ?string $role;
    public ?string $organization;
    public ?string $phone;
    public ?string $email;

    public function mount(int $collaboratorId): void
    {
        $this->collaboratorId   = $collaboratorId;
        $collaborator           = $this->collaborator();

        $this->name             = $collaborator->name;
        $this->role             = $collaborator->role;
        $this->organization     = $collaborator->organization;
        $this->phone            = $collaborator->phone;
        $this->email            = $collaborator->email;
    }

    public function render(): View
    {
        $collaborator = $this->collaborator();
        return view('livewire.cattle-raising.collaborators.collaborator-edit', [
            'collaborator' => $collaborator
        ]);
    }

    public function save(): void
    {
        $validated = $this->validate([
            'name'         => ['required', 'string', 'max:255', Rule::unique('collaborators')->ignore($this->collaboratorId)],
            'role'         => ['required', 'string', 'max:255'],
            'organization' => ['nullable', 'string', 'max:255'],
            'email'        => ['nullable', 'email', 'max:255'],
            'phone'        => ['nullable', 'string', 'max:20'],
        ]);

        $this->collaborator()->update($validated);

        $this->toastSuccess('Información actualizada.');
    }

    public function toggleEnabled(): void
    {
        $collaborator = $this->collaborator();

        $this->toastSuccess(
            $collaborator->toggleEnabled() ?
                'Colaborador habilitado' :
                'Colaborador deshabilitado'
        );
    }

    public function delete(): void
    {
        $this->collaborator()->delete();
        $this->flashToastSuccess('Colaborador eliminado.');
        redirect()->route('collaborators.index');
    }

    private function collaborator(): Collaborator
    {
        if ($this->collaborator == null) {
            $this->collaborator = Collaborator::findOrFail($this->collaboratorId);
        }

        return $this->collaborator;
    }

    private ?Collaborator $collaborator = null;
}
