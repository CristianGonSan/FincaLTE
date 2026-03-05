<?php

namespace App\Exports\Excel;

use Illuminate\Support\Collection;
use App\Exports\Excel\BaseExport;
use App\Models\CattleRaising\Collaborator;

class ExportCollaborators extends BaseExport
{
    /**
     * @param Collection<int, Collaborator> $results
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
            'role' => [
                'header' => 'Cargo o Rol',
            ],
            'organization' => [
                'header' => 'Organización',
            ],
            'phone' => [
                'header' => 'Teléfono',
            ],
            'email' => [
                'header' => 'Correo Electrónico',
            ],
            'disabled_at' => [
                'header' => 'Deshabilitado el',
                'format' => fn(Collaborator $item): string => $item->disabled_at?->format('d/m/Y h:i a') ?? 'Habilitado'
            ],
        ], $onlyColumns);
    }
}

