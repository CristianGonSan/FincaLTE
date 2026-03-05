<?php

namespace App\Exports\Excel;

use Illuminate\Support\Collection;
use App\Exports\Excel\BaseExport;
use App\Models\CattleRaising\Cattle;

class ExportCattle extends BaseExport
{
    /**
     * @param Collection<int, Cattle> $results
     * @param array<int, string> $onlyColumns
     */
    public function __construct(Collection $results, array $onlyColumns = [])
    {
        parent::__construct($results, [
            'id' => [
                'header' => 'ID',
            ],
            'name' => [
                'header' => 'Nombre',
            ],
            'ear_tag' => [
                'header' => 'Arete',
            ],
            'internal_tag' => [
                'header' => 'Tag Interno',
            ],
            'sex' => [
                'header' => 'Sexo',
                'format' => fn(Cattle $item): string => $item->sex->label()
            ],
            'birth_date' => [
                'header' => 'Fecha de Nacimiento',
                'format' => fn(Cattle $item): string => $item->birth_date->format('d/m/Y')
            ],
            'current_weight' => [
                'header' => 'Peso Actual (kg)',
            ],
            'purpose' => [
                'header' => 'Propósito',
                'format' => fn(Cattle $item): string => $item->purpose->label()
            ],
            'entry_date' => [
                'header' => 'Fecha de Ingreso',
                'format' => fn(Cattle $item): string => $item->entry_date?->format('d/m/Y') ?? ''
            ],
            'reproductive_status' => [
                'header' => 'Estado Reproductivo',
                'format' => fn(Cattle $item): string => $item->reproductive_status->label()
            ],
            'health_status' => [
                'header' => 'Estado de Salud',
                'format' => fn(Cattle $item): string => $item->health_status->label()
            ],
            'zootechnical_category' => [
                'header' => 'Categoría Zootécnica',
                'format' => fn(Cattle $item): string => $item->zootechnical_category->label()
            ],
            'horns_status' => [
                'header' => 'Estado de Cuernos',
                'format' => fn(Cattle $item): string => $item->horns_status->label()
            ],
            'conception_method' => [
                'header' => 'Método de Concepción',
                'format' => fn(Cattle $item): string => $item->conception_method->label()
            ],
            'on_farm' => [
                'header' => 'En Rancho',
                'format' => fn(Cattle $item): string => $item->on_farm ? 'Sí' : 'No'
            ],
            'breed' => [
                'header' => 'Raza',
                'format' => fn(Cattle $item): string => $item->breed->name
            ],
            'father_id' => [
                'header' => 'ID Padre',
            ],
            'mother_id' => [
                'header' => 'ID Madre',
            ],
            'disabled_at' => [
                'header' => 'Deshabilitado el',
                'format' => fn(Cattle $item): string => $item->disabled_at?->format('d/m/Y h:i a') ?? 'Habilitado'
            ],
            'notes' => [
                'header' => 'Notas',
            ]
        ], $onlyColumns);
    }
}
