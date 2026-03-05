<?php

namespace App\Exports\Excel;

use Illuminate\Support\Collection;
use App\Exports\Excel\BaseExport;
use App\Models\CattleRaising\Breed;

class ExportBreeds extends BaseExport
{
    /**
     * @param Collection<int, Breed> $results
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
            'description' => [
                'header' => 'Descripción',
            ],
            'cattle_count' => [
                'header' => 'Cantidad de Ganado',
                'format' => fn(Breed $item): string => $item->cattle()->count()
            ],
            'disabled_at' => [
                'header' => 'Deshabilitada el',
                'format' => fn(Breed $item): string => $item->disabled_at?->format('d/m/Y h:i a') ?? 'Habilitado'
            ],
        ], $onlyColumns);
    }
}
