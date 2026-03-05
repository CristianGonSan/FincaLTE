<?php

namespace App\Exports\Excel;

use Illuminate\Support\Collection;
use App\Exports\Excel\BaseExport;
use App\Models\CattleRaising\Medication;

class ExportMedications extends BaseExport
{
    /**
     * @param Collection<int, Medication> $results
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
            'therapeutic_use' => [
                'header' => 'Uso Terapéutico',
            ],
            'active_ingredient' => [
                'header' => 'Ingrediente Activo',
            ],
            'route_of_administration' => [
                'header' => 'Vía de Administración',
            ],
            'disabled_at' => [
                'header' => 'Deshabilitado el',
                'format' => fn(Medication $item): string => $item->disabled_at?->format('d/m/Y h:i a') ?? 'Habilitado'
            ],
        ], $onlyColumns);
    }
}
