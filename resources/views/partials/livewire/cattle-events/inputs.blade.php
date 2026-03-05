@php
    use App\Enums\CattleRaising\CattleEventType;
    use App\Enums\CattleRaising\Cattle\HealthStatus;
    use App\Enums\CattleRaising\Cattle\ConceptionMethod;
    use App\Enums\CattleRaising\Cattle\HornsStatus;
@endphp

@switch($event_type)
    @case(CattleEventType::HEALTH)
        <x-adminlte-select fgroup-class="col-md-12" name="health" label="Salud" wire:model.change="data.health_status" required>
            <x-adminlte-options :options="HealthStatus::options()" />
        </x-adminlte-select>

        @if (($data['health_status'] ?? null) != HealthStatus::HEALTHY->value)
            @if (($data['health_status'] ?? null) == HealthStatus::SICK->value)
                <x-adminlte-input fgroup-class="col-md-12" name="disease_name" label="Enfermedad *"
                    placeholder="Nombre de la Enfermedad" wire:model="data.disease_name" required />
            @endif

            <x-adminlte-textarea fgroup-class="col-md-12" name="parts" label="Partes Afectadas"
                placeholder="Indique las apartes afectadas" rows="2" wire:model="data.parts" />
        @endif
    @break

    @case(CattleEventType::FEEDING)
        <x-adminlte-input fgroup-class="col-md-6" name="food_name" label="Alimento *" placeholder="Nombre del Alimento"
            type='text' wire:model="data.food_name" required />
        <x-adminlte-input fgroup-class="col-md-6" name="quantity" label="Cantidad (Kilos) *" placeholder="Cantidad de alimento"
            type='number' step='0.001' min='0' wire:model="data.quantity" required />
    @break

    @case(CattleEventType::SUPPLEMENTATION)
        <x-adminlte-input fgroup-class="col-md-6" name="supplement_name" label="Suplemento *"
            placeholder="Nombre del Suplemento" type='text' wire:model="data.supplement_name" required />
        <x-adminlte-input fgroup-class="col-md-6" name="quantity" label="Cantidad (Kilos) *"
            placeholder="Cantidad de suplementos" type='number' step='0.001' min='0' wire:model="data.quantity"
            required />
    @break

    @case(CattleEventType::INSEMINATION)
        <x-adminlte-select fgroup-class="col-md-12" name="conception_method" label="Método"
            wire:model.change="data.conception_method" required>
            <x-adminlte-options :options="ConceptionMethod::options()" />
        </x-adminlte-select>

        <x-adminlte-input fgroup-class="col-md-6" name="father_id" label="Padre" placeholder="Ingrese el id del ejemplar macho"
            type='number' min="0" step="1" wire:model="data.father_id" />

        @if (($data['conception_method'] ?? null) == ConceptionMethod::ARTIFICIAL->value)
            <x-adminlte-input fgroup-class="col-md-6" name="straw_id" label="Pajilla" placeholder="id de la pajilla"
                type='text' wire:model="data.straw_id" />
        @endif

        @if (($data['conception_method'] ?? null) == ConceptionMethod::EMBRYO_TRANSFER->value)
            <x-adminlte-input fgroup-class="col-md-6" name="mother_id" label="Madre"
                placeholder="Ingrese el id del ejemplar hembra" type='number' min="0" step="1"
                wire:model="data.mother_id" />
        @endif
    @break

    @case(CattleEventType::PALPATION)
        <x-adminlte-select fgroup-class="col-md-12" name="pregnant" label="Resultado" wire:model.change="data.is_pregnant"
            required>
            <option value="1">Preñada</option>
            <option value="0">No Preñada</option>
        </x-adminlte-select>

        @if ($data['is_pregnant'])
            <x-adminlte-input fgroup-class="col-md-6" name="pregnancy_start_date" label="Fecha de inicio" type="date"
                wire:model="data.pregnancy_start_date" />
            <x-adminlte-input fgroup-class="col-md-6" name="estimated_due_date" label="Fecha Estimada" type="date"
                wire:model="data.estimated_due_date" />
        @endif
    @break

    @case(CattleEventType::BIRTH)
        <x-adminlte-input fgroup-class="col-md-12" name="descendant_id" label="Decendiente" placeholder="id del decendiente"
            type='number' min="0" step="1" wire:model="data.descendant_id" />
    @break

    @case(CattleEventType::DEHORNING)
        <x-adminlte-select fgroup-class="col-md-12" name="horns" label="Cuernos" wire:model="data.horns_status" required>
            <x-adminlte-options :options="HornsStatus::options()" />
        </x-adminlte-select>
    @break

    @case(CattleEventType::COST)
        <x-adminlte-input fgroup-class="col-md-12" name="data.amount" label="Monto MXN *" placeholder="Precio de Compra"
            type='number' step='0.01' min='0' wire:model="data.amount" required />
    @break

    @case(CattleEventType::QUOTATION)
        <x-adminlte-input fgroup-class="col-md-12" name="data.amount" label="Monto MXN *" placeholder="Precio de Venta"
            type='number' step='0.01' min='0' wire:model="data.amount" required />
    @break

    @case(CattleEventType::SALE)
        <x-adminlte-input fgroup-class="col-md-12" name="data.amount" label="Monto MXN *" placeholder="Precio de Venta"
            type='number' step='0.01' min='0' wire:model="data.amount" required />
    @break

    @case(CattleEventType::SLAUGHTERING)
        <x-adminlte-input fgroup-class="col-md-12" name="data.meat_amount" label="Carne (Kilos) *"
            placeholder="Kilos de carne optenida" type='number' step='0.001' min='0'
            wire:model="data.meat_amount" required />
    @break

    @default
@endswitch
