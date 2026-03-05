<?php

namespace App\Livewire\CattleRaising\Cattle;

use App\Enums\CattleRaising\WeighingType;
use App\Enums\CattleRaising\Cattle\{
    ZootechnicalCategory,
    ConceptionMethod,
    HornsStatus,
    Purpose,
    Sex,
};

use App\Models\CattleRaising\Cattle;
use App\Traits\SweetAlert2\FlashToast;
use Carbon\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;

class CattleCreate extends Component
{
    use WithFileUploads;
    use FlashToast;

    public $profile_photo = null;    // Foto de perfil

    public ?string $name;              // Nombre
    public ?string $ear_tag;           // Arete
    public ?string $internal_tag;      // No. Interno

    public string $sex;               // Sexo
    public string $zootechnical_category;
    public string $purpose;           // Propósito
    public string $horns_status;       // Estado de cuernos

    public float $current_weight;     // Peso actual (kg)
    public string $conception_method; // Método de concepción

    public ?string $notes;            // Notas

    public string $birth_date;         // Fecha de nacimiento
    public ?float $birth_date_weight;  // Peso al nacer (kg)

    public ?string $weaning_date;     // Fecha de destete
    public ?float $weaning_weight;    // Peso al destete (kg)

    public string $entry_date;          // Fecha de ingreso

    public int $breed_id;             // Raza (relación)
    public ?int $father_id;           // Padre (relación)
    public ?int $mother_id;           // Madre (relación)


    public function mount(): void
    {
        $this->sex                      = Sex::FEMALE->value;
        $this->zootechnical_category    = ZootechnicalCategory::COW->value;
        $this->conception_method        = ConceptionMethod::NATURAL->value;
        $this->horns_status             = HornsStatus::HORNED->value;
        $this->purpose                  = Purpose::MILK->value;

        $this->birth_date       = now()->format('Y-m-d');
        $this->weaning_date     = now()->format('Y-m-d');
        $this->entry_date       = now()->format('Y-m-d');
    }

    public function render(): View
    {
        return view('livewire.cattle-raising.cattle.cattle-create');
    }

    public function save(): void
    {
        //Validación
        $validated = $this->validate([
            'name'                  => ['nullable', 'string', 'max:128'],
            'ear_tag'               => ['nullable', 'string', 'max:64', Rule::unique('cattle')],
            'internal_tag'          => ['nullable', 'string', 'max:64', Rule::unique('cattle')],

            'birth_date'            => ['required', 'date'],
            'birth_date_weight'     => ['nullable', 'numeric', 'min:0', 'max:9999.999'],

            'weaning_date'          => ['nullable', 'date'],
            'weaning_weight'        => ['nullable', 'numeric', 'min:0', 'max:9999.999'],
            'current_weight'        => ['required', 'numeric', 'min:0', 'max:9999.999'],
            'notes'                 => ['nullable', 'string', 'max:2000'],
            'entry_date'            => ['nullable', 'date'],

            'sex'                   => ['required', new Enum(Sex::class)],
            'zootechnical_category' => ['nullable', new Enum(ZootechnicalCategory::class)],
            'conception_method'     => ['required', new Enum(ConceptionMethod::class)],
            'horns_status'          => ['required', new Enum(HornsStatus::class)],
            'purpose'               => ['required', new Enum(Purpose::class)],

            'breed_id'              => ['required', Rule::exists('breeds', 'id')->where('disabled_at', null)],
            'father_id'             => ['nullable', Rule::exists('cattle', 'id')->where('disabled_at', null)],
            'mother_id'             => ['nullable', Rule::exists('cattle', 'id')->where('disabled_at', null)],
        ]);

        if ($validated['zootechnical_category'] == null) {
            $validated['zootechnical_category'] =
                ZootechnicalCategory::fromBirthDateAndSex(
                    Carbon::createFromDate(
                        $validated['birth_date']
                    ),
                    Sex::from($validated['sex'])
                );
        }

        //Creación
        $cattle = Cattle::create($validated);

        if (!$validated['name']) {
            $cattle->name = "Ejemplar #$cattle->id";
            $cattle->save();
        }

        //Pesaje
        $weighings = $cattle->weighings();

        if ($validated['birth_date'] && $validated['birth_date_weight']) {
            $weighings->create([
                'weight'        => $validated['birth_date_weight'],
                'weighing_date' => $validated['birth_date'],
                'weighing_type' => WeighingType::BIRTH
            ]);
        }

        if ($validated['weaning_date'] && $validated['weaning_weight']) {
            $weighings->create([
                'weight'        => $validated['weaning_weight'],
                'weighing_date' => $validated['weaning_date'],
                'weighing_type' => WeighingType::WEANING
            ]);
        }

        $weighings->create([
            'weight'        => $validated['current_weight'],
            'weighing_date' => $validated['entry_date'],
            'weighing_type' => WeighingType::CONTROL
        ]);

        //Imagen
        if ($this->profile_photo != null) {
            $cattle->addMedia($this->profile_photo->getRealPath())
                ->usingFileName($this->profile_photo->getClientOriginalName())
                ->toMediaCollection('profile_photo');
        }

        //Redireccionar
        $this->flashToastSuccess('Ganado registrado.');
        redirect()->route('cattle.show', $cattle->id);
    }
}
