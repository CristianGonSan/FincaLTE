<?php

namespace App\Livewire\CattleRaising\Cattle;

use App\Enums\CattleRaising\Cattle\{
    ConceptionMethod,
    HornsStatus,
    Purpose,
    Sex,
    ZootechnicalCategory
};

use App\Models\CattleRaising\Cattle;
use App\Traits\SweetAlert2\Livewire\Toast;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\WithFileUploads;

class CattleEdit extends Component
{
    use WithFileUploads;
    use Toast;

    public $cattleId;

    public $profile_photo = null;
    public ?string $urlImage = null;

    public ?string $name;              // Nombre
    public ?string $ear_tag;           // Arete
    public ?string $internal_tag;      // No. Interno

    public string $conception_method; // Método de concepción
    public string $sex;               // Sexo
    public string $zootechnical_category;
    public string $purpose;           // Propósito
    public string $horns_status;       // Estado de cuernos

    public ?string $notes;

    public $birth_date;
    public $entry_date;

    public int $breed_id;             // Raza (relación)
    public string $breedText;
    public ?int $mother_id = null;           // Madre (relación)
    public ?string $motherText;
    public ?int $father_id = null;           // Padre (relación)
    public ?string $fatherText;


    public function mount(int $cattleId): void
    {
        $this->cattleId             = $cattleId;

        $cattle                     = $this->cattle();

        $this->name                 = $cattle->name;
        $this->ear_tag              = $cattle->ear_tag;
        $this->internal_tag         = $cattle->internal_tag;
        $this->purpose              = $cattle->purpose->value;

        $breed                      = $cattle->breed;
        $this->breed_id             = $breed->id;
        $this->breedText            = $breed->name;

        $mother                     = $cattle->mother;
        $this->mother_id            = $mother?->id;
        $this->motherText           = $mother?->identify();

        $father                     = $cattle->father;
        $this->father_id            = $father?->id;
        $this->fatherText           = $father?->identify();

        $this->sex                      = $cattle->sex->value;
        $this->zootechnical_category    = $cattle->zootechnical_category->value;
        $this->conception_method        = $cattle->conception_method->value;
        $this->horns_status             = $cattle->horns_status->value;

        $this->notes                    = $cattle->notes;

        $this->birth_date           = $cattle->birth_date->format('Y-m-d');
        $this->entry_date           = $cattle->entry_date->format('Y-m-d');

        $this->urlImage             = $cattle->getProfilePhotoUrl();
    }

    public function render(): View
    {
        return view('livewire.cattle-raising.cattle.cattle-edit', [
            'identify' => $this->cattle()->identify()
        ]);
    }

    public function save(): void
    {
        $cattle = $this->cattle();

        $rules = [
            'name'                  => ['nullable', 'string', 'max:128'],
            'ear_tag'               => ['nullable', 'string', 'max:64', Rule::unique('cattle')->ignore($this->cattleId)],
            'internal_tag'          => ['nullable', 'string', 'max:64', Rule::unique('cattle')->ignore($this->cattleId)],

            'birth_date'            => ['required', 'date'],
            'entry_date'            => ['nullable', 'date'],

            'sex'                   => ['required', new Enum(Sex::class)],
            'zootechnical_category' => ['required', new Enum(ZootechnicalCategory::class)],
            'conception_method'     => ['required', new Enum(ConceptionMethod::class)],
            'horns_status'          => ['required', new Enum(HornsStatus::class)],
            'purpose'               => ['required', new Enum(Purpose::class)],

            'notes'                 => ['nullable', 'string'],
        ];

        if ($this->breed_id !== $cattle->breed_id) {
            $rules['breed_id'] = [
                'required',
                Rule::exists('breeds', 'id')->where('disabled_at', null)
            ];
        }

        if ($this->mother_id !== $cattle->mother_id) {
            $rules['mother_id'] = [
                'nullable',
                Rule::exists('cattle', 'id')->where('disabled_at', null)
            ];
        }

        if ($this->father_id !== $cattle->father_id) {
            $rules['father_id'] = [
                'nullable',
                Rule::exists('cattle', 'id')->where('disabled_at', null)
            ];
        }

        $validated = $this->validate($rules);

        $cattle->update($validated);

        if ($this->profile_photo != null) {
            $cattle->addMedia($this->profile_photo->getRealPath())
                ->usingFileName($this->profile_photo->getClientOriginalName())
                ->toMediaCollection('profile_photo');

            $this->profile_photo = null;
        }

        $this->toastSuccess('Información actualizada');
    }

    private function cattle(): Cattle
    {
        if ($this->cattle == null) {
            $this->cattle = Cattle::findOrFail($this->cattleId);
        }
        return $this->cattle;
    }

    private ?Cattle $cattle = null;
}
