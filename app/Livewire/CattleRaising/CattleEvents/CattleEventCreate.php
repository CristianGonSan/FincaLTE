<?php

namespace App\Livewire\CattleRaising\CattleEvents;

use App\Enums\CattleRaising\Cattle\CattleStatus;
use App\Enums\CattleRaising\CattleEventType;
use App\Enums\CattleRaising\Cattle\{
    ConceptionMethod,
    HealthStatus,
    HornsStatus,
    ReproductiveStatus,
    Sex,
    ZootechnicalCategory
};

use App\Models\CattleRaising\{
    Cattle,
    Collaborator,
    Medication
};
use App\Models\CattleRaising\CattleEvent\{
    CattleEvent,
    CattleEventCollaborator,
    CattleEventMedication
};

use App\Traits\SweetAlert2\FlashToast;
use Livewire\Component;
use Livewire\WithFileUploads;

use Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use Illuminate\View\View;
use Str;

class CattleEventCreate extends Component
{
    use WithFileUploads;
    use FlashToast;

    //Control
    public ?int $fixedId = null;
    public ?int $cattleId = null;
    public ?string $cattleText = null;

    //Campos de DB
    public ?string $title;
    public CattleEventType $event_type;
    public $event_date;
    public ?string $notes;

    //Arrays
    public array $seletedMedications = [];
    public array $seletedCollaborators = [];

    public array $data = [];


    public function mount(?int $fixedId = null): void
    {
        $this->fixedId      = $fixedId;
        $this->cattleId     = $fixedId;
        $this->event_date   = now()->format('Y-m-d\TH:i');
        $this->event_type   = CattleEventType::PARTICULAR;

        if ($fixedId) {
            $cattle = Cattle::findOrFail($fixedId);
            $this->cattleId = $cattle->id;
            $this->cattleText = $cattle->identify();
        }
    }

    public function render(): View
    {
        return view('livewire.cattle-raising.cattle-events.cattle-event-create');
    }

    public function save(): void
    {
        $validated = $this->validate();

        $validated['cattle_id'] = $validated['cattleId'];
        $validated['user_id']   = Auth::id();

        DB::transaction(function () use ($validated) {
            $cattleEvent = CattleEvent::create($validated);
            //dd($cattleEvent);
            $this->saveMedication($cattleEvent->id);
            $this->saveCollaborators($cattleEvent->id);

            $cattle = $cattleEvent->cattle;

            $lastCattleEvent = $cattle->lastEvent($this->event_type);

            if ($lastCattleEvent != null && $cattleEvent->id === $lastCattleEvent->id) {
                $lastCattleEventData = $lastCattleEvent->data;
                switch ($this->event_type) {
                    case CattleEventType::HEALTH:
                        $cattle->health_status = $lastCattleEventData['health_status'];
                        break;

                    case CattleEventType::WEANING:
                        if ($cattle->zootechnical_category == ZootechnicalCategory::CALF) {
                            $cattle->zootechnical_category =
                                $cattle->sex == Sex::MALE
                                ? ZootechnicalCategory::BULL
                                : ZootechnicalCategory::HEIFER;
                        }
                        break;

                    case CattleEventType::CASTRATION:
                        if ($cattle->zootechnical_category == ZootechnicalCategory::BULL) {
                            $cattle->zootechnical_category = ZootechnicalCategory::STEER;
                        }
                        break;

                    case CattleEventType::INSEMINATION:
                        $cattle->reproductive_status = ReproductiveStatus::INSEMINATED;
                        break;

                    case CattleEventType::PALPATION:
                        $cattle->reproductive_status = $lastCattleEventData['is_pregnant']
                            ? ReproductiveStatus::PREGNANT
                            : ReproductiveStatus::EMPTY;
                        break;

                    case CattleEventType::BIRTH:
                        if ($cattle->reproductive_status == ReproductiveStatus::PREGNANT) {
                            $lastPalpationEvent = $cattle->lastEvent(CattleEventType::PALPATION);
                            if ($lastPalpationEvent) {
                                $data = $lastPalpationEvent->data;
                                if ($data['is_pregnant'] == true) {
                                    $data['is_completed'] = true;;
                                    $lastPalpationEvent->data = $data;
                                    $lastPalpationEvent->save();
                                }
                            }
                        }

                        $cattle->reproductive_status = ReproductiveStatus::EMPTY;
                        break;
                    case CattleEventType::ABORTION:
                        if ($cattle->reproductive_status == ReproductiveStatus::PREGNANT) {
                            $lastPalpationEvent = $cattle->lastEvent(CattleEventType::PALPATION);
                            if ($lastPalpationEvent) {
                                $data = $lastPalpationEvent->data;
                                if ($data['is_pregnant'] == true) {
                                    $data['is_disrupted'] = true;;
                                    $lastPalpationEvent->data = $data;
                                    $lastPalpationEvent->save();
                                }
                            }
                        }

                        $cattle->reproductive_status = ReproductiveStatus::EMPTY;
                        break;

                    case CattleEventType::DEHORNING:
                        $cattle->horns_status = $lastCattleEventData['horns_status'];
                        break;

                    case CattleEventType::LOSS:
                        $cattle->cattle_status = CattleStatus::LOSS;
                        break;

                    case CattleEventType::SLAUGHTERING:
                        $cattle->cattle_status = CattleStatus::SLAUGHTERED;
                        break;

                    case CattleEventType::SALE:
                        $cattle->cattle_status = CattleStatus::SOLD;
                        break;
                    case CattleEventType::RESTORE:
                        $cattle->cattle_status = CattleStatus::AVAILABLE;
                        break;
                };

                $cattle->save();
            }
        });

        $this->flashToastSuccess('Evento registrado.');

        redirect($this->fixedId
            ? route('cattle.show', $this->fixedId) . '#pills-events'
            : route('cattle-events.index'));
    }

    private function saveMedication(int $cattleEventId): void
    {
        foreach ($this->seletedMedications as $medication) {
            CattleEventMedication::create([
                'cattle_event_id'   => $cattleEventId,
                'medication_id'     => $medication['id'],
                'dose_amount'       => $medication['dose_amount'],
                'dose_unit'         => $medication['dose_unit'],
            ]);
        }
    }

    private function saveCollaborators(int $cattleEventId): void
    {
        foreach ($this->seletedCollaborators as $collaborator) {
            CattleEventCollaborator::create([
                'cattle_event_id'   => $cattleEventId,
                'collaborator_id'   => $collaborator['id'],
                'role_in_activity'  => $collaborator['role_in_activity'] ?? null,
            ]);
        }
    }

    public function addMedication($medicationId): void
    {
        $medication = Medication::findOrFail($medicationId, ['name']);

        $index = Str::random(10);

        $this->seletedMedications[$index] = [
            'id'            => $medicationId,
            'name'          => $medication->name,
            'dose_amount'   => null,
            'dose_unit'     => null
        ];

        $this->dispatch('addedMedication');
    }

    public function removeMedication($index): void
    {
        unset($this->seletedMedications[$index]);
    }

    public function addCollaborator($collaboratorId): void
    {
        $collaborator = Collaborator::findOrFail($collaboratorId, ['name', 'role']);
        $index = Str::random(10);

        $this->seletedCollaborators[$index] = [
            'id'                => $collaboratorId,
            'name'              => $collaborator->name,
            'role_in_activity'  => $collaborator->role,
        ];

        $this->dispatch('addedCollaborator');
    }

    public function removeCollaborator($index): void
    {
        unset($this->seletedCollaborators[$index]);
    }



    public function setEventType(CattleEventType $event_type): void
    {
        $this->event_type = $event_type;
        $data = &$this->data;

        switch ($event_type) {
            case CattleEventType::HEALTH:
                $data['health_status'] = HealthStatus::getDefault()->value;
                break;

            case CattleEventType::INSEMINATION:
                $data['conception_method'] = ConceptionMethod::getDefault()->value;
                break;

            case CattleEventType::PALPATION:
                $data['is_pregnant'] = '1';
                break;

            case CattleEventType::DEHORNING:
                $data['horns_status'] = HornsStatus::getDefault()->value;
                break;

            default:
                $data = [];
        }
    }

    public function rules(): array
    {
        $default = [
            'cattleId'    => ['required', Rule::exists('cattle', 'id')],
            'title'       => ['nullable', 'string', 'max:255'],
            'event_type'  => ['required', new Enum(CattleEventType::class)],
            'event_date'  => ['required', 'date'],
            'notes'       => ['nullable', 'string', 'max:2000'],
        ];
        $rules = [];

        switch ($this->event_type) {
            case CattleEventType::HEALTH:
                $rules = [
                    'data.health_status' => ['required', new Enum(HealthStatus::class)],
                    'data.parts'         => ['nullable', 'string'],
                ];
                if (($this->data['health_status'] ?? null) == HealthStatus::SICK->value) {
                    $rules['data.disease_name'] = ['required', 'string'];
                }
                break;

            case CattleEventType::FEEDING:
                $rules = [
                    'data.food_name' => ['required', 'string'],
                    'data.quantity'  => ['required', 'numeric', 'min:0'],
                ];
                break;

            case CattleEventType::SUPPLEMENTATION:
                $rules = [
                    'data.supplement_name' => ['required', 'string'],
                    'data.quantity'        => ['required', 'numeric', 'min:0'],
                ];
                break;

            case CattleEventType::INSEMINATION:
                $rules = [
                    'data.conception_method' => ['required', new Enum(ConceptionMethod::class)],
                    'data.father_id'         => ['nullable', Rule::exists('cattle', 'id')],
                ];
                $conceptionMethod = $this->data['conception_method'] ?? null;
                if ($conceptionMethod == ConceptionMethod::ARTIFICIAL->value) {
                    $rules['data.straw_id'] = ['nullable'];
                } elseif ($conceptionMethod == ConceptionMethod::EMBRYO_TRANSFER->value) {
                    $rules['data.mother_id'] = ['nullable', Rule::exists('cattle', 'id')];
                }
                break;

            case CattleEventType::PALPATION:
                $rules = [
                    'data.is_pregnant' => ['required', 'boolean'],
                ];
                break;

            case CattleEventType::BIRTH:
                $rules = [
                    'data.descendant_id' => ['nullable', Rule::exists('cattle', 'id')],
                ];
                break;

            case CattleEventType::DEHORNING:
                $rules = [
                    'data.horns_status' => ['required', new Enum(HornsStatus::class)],
                ];
                break;

            case CattleEventType::COST:
            case CattleEventType::QUOTATION:
            case CattleEventType::SALE:
                $rules = [
                    'data.amount' => ['required', 'numeric', 'min:0'],
                ];
                break;

            case CattleEventType::SLAUGHTERING:
                $rules = [
                    'data.meat_amount' => ['required', 'numeric', 'min:0'],
                ];
                break;

            default:
                $rules = [];
        }

        return [...$default, ...$rules];
    }
}
