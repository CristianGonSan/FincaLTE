<?php

namespace App\Exports\Excel;

use Illuminate\Support\Collection;
use App\Exports\Excel\BaseExport;
use App\Models\CattleRaising\CattleEvent\CattleEvent;

class ExportCattleEvents extends BaseExport
{
    /**
     * @param Collection<int, CattleEvent> $results
     * @param array<int, string> $onlyColumns
     */
    public function __construct(Collection $results, array $onlyColumns = [])
    {
        parent::__construct($results, [
            'id' => [
                'header' => 'ID',
            ],
            'cattle' => [
                'header' => 'Ejemplar',
                'format' => fn(CattleEvent $item): string => $item->cattle->identify()
            ],
            'user' => [
                'header' => 'Usuario',
                'format' => fn(CattleEvent $item): string => $item->user?->name ?? ''
            ],
            'title' => [
                'header' => 'Título'
            ],
            'event_type' => [
                'header' => 'Tipo de Evento',
                'format' => fn(CattleEvent $item): string => $item->event_type->label()
            ],
            'event_date' => [
                'header' => 'Fecha del Evento',
                'format' => fn(CattleEvent $item): string => $item->event_date->format('d/m/Y h:i a')
            ],
            'notes' => [
                'header' => 'Notas',
            ]
        ], $onlyColumns);
    }
}
