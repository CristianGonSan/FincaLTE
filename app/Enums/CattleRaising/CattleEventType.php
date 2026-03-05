<?php

namespace App\Enums\CattleRaising;

use App\Enums\CattleRaising\Cattle\Sex;

enum CattleEventType: string
{
    //Generico
    case PARTICULAR         = 'particular'; //Particular

        //Eventos Santiarios
    case HEALTH             = 'health'; //Sanidad DO
    case VACCINATION        = 'vaccination'; //Vacunación
    case TREATMENT          = 'treatment'; //Tratamiento

        //Eventos Productivos
    case FEEDING            = 'feeding'; //Alimentación D
    case SUPPLEMENTATION    = 'supplementation'; //Suplementación D

        //Eventos Reproductivos
    case WEANING            = 'weaning'; //Destete O
    case HEAT               = 'heat'; //Celo
    case CASTRATION         = 'castration'; //Castración O
    case INSEMINATION       = 'insemination'; //Inseminación DO
    case PALPATION          = 'palpation'; //Palpación DO
    case BIRTH              = 'birth'; //Parto O
    case ABORTION           = 'abortion'; //Aborto O

        //Eventos Administrativos
    case DEHORNING          = 'dehorning'; //Descorne DO
    case TRANSFER           = 'transfer'; //Transferencia
    case LOSS               = 'loss'; //Perdida O

        //Eventos financieros
    case COST               = 'cost'; //Costo D
    case QUOTATION          = 'quotation'; //Cotización D
    case SLAUGHTERING       = 'slaughtering'; //Faenado DO
    case SALE               = 'sale'; //Venta DO
    case RESTORE            = 'restore'; //Restaurar O


    public static function options(): array
    {
        $options = [];

        foreach (self::settings() as $value => $option) {
            $options[$value] = $option['label'];
        };

        return $options;
    }

    public static function optionsByFemale(): array
    {
        $options = [];

        foreach (self::settings() as $value => $option) {
            if ($option['onlySex'] != Sex::MALE->value) {
                $options[$value] = $option['label'];
            }
        }

        return $options;
    }

    public static function optionsByMale(): array
    {
        $options = [];

        foreach (self::settings() as $value => $option) {
            if ($option['onlySex'] != Sex::FEMALE->value) {
                $options[$value] = $option['label'];
            }
        }

        return $options;
    }

    public function label(): string
    {
        return self::settings()[$this->value]['label'];
    }

    public function description(): string
    {
        return self::settings()[$this->value]['description'];
    }

    public function color(): string
    {
        return self::settings()[$this->value]['color'];
    }

    public static function settings(): array
    {
        return [
            // Genérico
            self::PARTICULAR->value => [
                'label'       => 'Particular',
                'description' => 'Evento informativo sin efectos sobre el ejemplar. Útil para registrar observaciones o notas.',
                'onlySex'     => null,
                'color'       => '#9E9E9E'
            ],

            // Eventos Sanitarios
            self::HEALTH->value => [
                'label'       => 'Salud',
                'description' => 'Permite registrar y actualizar el estado sanitario del ejemplar.',
                'onlySex'     => null,
                'color'       => '#4CAF50'
            ],
            self::VACCINATION->value => [
                'label'       => 'Vacunación',
                'description' => 'Registra las vacunas aplicadas al ejemplar.',
                'onlySex'     => null,
                'color'       => '#2196F3'
            ],
            self::TREATMENT->value => [
                'label'       => 'Tratamiento',
                'description' => 'Registra la aplicación de medicamentos o tratamientos veterinarios.',
                'onlySex'     => null,
                'color'       => '#00BCD4'
            ],

            // Eventos Productivos
            self::FEEDING->value => [
                'label'       => 'Alimentación',
                'description' => 'Permite registrar el tipo y la cantidad de alimento suministrado.',
                'onlySex'     => null,
                'color'       => '#8BC34A'
            ],
            self::SUPPLEMENTATION->value => [
                'label'       => 'Suplementación',
                'description' => 'Permite registrar los suplementos nutricionales administrados al ejemplar.',
                'onlySex'     => null,
                'color'       => '#CDDC39'
            ],

            // Eventos Reproductivos
            self::WEANING->value => [
                'label'       => 'Destete',
                'description' => 'Registra la separación de la cría de su madre y actualiza el estado reproductivo correspondiente.',
                'onlySex'     => Sex::FEMALE->value,
                'color'       => '#FFB300'
            ],
            self::HEAT->value => [
                'label'       => 'Celo',
                'description' => 'Registra la detección del período fértil de una hembra.',
                'onlySex'     => Sex::FEMALE->value,
                'color'       => '#E91E63'
            ],
            self::CASTRATION->value => [
                'label'       => 'Castración',
                'description' => 'Registra la castración del ejemplar y actualiza su condición reproductiva.',
                'onlySex'     => Sex::MALE->value,
                'color'       => '#F44336'
            ],
            self::INSEMINATION->value => [
                'label'       => 'Inseminación',
                'description' => 'Permite registrar una inseminación y establecer al ejemplar como “servido”.',
                'onlySex'     => Sex::FEMALE->value,
                'color'       => '#9C27B0'
            ],
            self::PALPATION->value => [
                'label'       => 'Palpación',
                'description' => 'Permite registrar el resultado de una palpación y actualizar el estado de gestación.',
                'onlySex'     => Sex::FEMALE->value,
                'color'       => '#BA68C8'
            ],
            self::BIRTH->value => [
                'label'       => 'Parto',
                'description' => 'Registra la fecha de parto y finaliza el período de gestación del ejemplar.',
                'onlySex'     => Sex::FEMALE->value,
                'color'       => '#FF9800'
            ],
            self::ABORTION->value => [
                'label'       => 'Aborto',
                'description' => 'Registra un aborto y actualiza el estado reproductivo del ejemplar.',
                'onlySex'     => Sex::FEMALE->value,
                'color'       => '#D32F2F'
            ],

            // Eventos Administrativos
            self::DEHORNING->value => [
                'label'       => 'Descorne',
                'description' => 'Permite registrar el procedimiento de descorne y el estado actual de los cuernos.',
                'onlySex'     => null,
                'color'       => '#795548'
            ],
            self::TRANSFER->value => [
                'label'       => 'Transferencia',
                'description' => 'Registra el traslado del ejemplar entre lotes o establecimientos.',
                'onlySex'     => null,
                'color'       => '#03A9F4'
            ],
            self::LOSS->value => [
                'label'       => 'Pérdida',
                'description' => 'Registra la pérdida del ejemplar por muerte o desaparición. Sin optener beneficios.',
                'onlySex'     => null,
                'color'       => '#9E0000'
            ],

            // Eventos Financieros
            self::COST->value => [
                'label'       => 'Costeo',
                'description' => 'Registra un gasto o inversión relacionada con el ejemplar o la producción.',
                'onlySex'     => null,
                'color'       => '#607D8B'
            ],
            self::QUOTATION->value => [
                'label'       => 'Cotización',
                'description' => 'Permite registrar o actualizar el valor estimado del ejemplar.',
                'onlySex'     => null,
                'color'       => '#00BCD4'
            ],
            self::SLAUGHTERING->value => [
                'label'       => 'Faenado',
                'description' => 'Registra el faenado del ejemplar y lo marca como sacrificado.',
                'onlySex'     => null,
                'color'       => '#BF360C'
            ],
            self::SALE->value => [
                'label'       => 'Venta',
                'description' => 'Registra la venta del ejemplar y lo retira del stock activo.',
                'onlySex'     => null,
                'color'       => '#d5f837ff'
            ],
            self::RESTORE->value => [
                'label'       => 'Restablecer',
                'description' => 'Establece al ejemplar como "Disponible" en caso de error.',
                'onlySex'     => null,
                'color'       => '#2E7D32'
            ]
        ];
    }

    public static function optGroup(): array
    {
        return [
            'Eventos Genérico' => [
                self::PARTICULAR
            ],
            'Eventos Sanitarios' => [
                self::HEALTH,
                self::VACCINATION,
                self::TREATMENT
            ],
            'Eventos Productivos' => [
                self::FEEDING,
                self::SUPPLEMENTATION
            ],
            'Eventos Reproductivos' => [
                self::WEANING,
                self::HEAT,
                self::CASTRATION,
                self::INSEMINATION,
                self::PALPATION,
                self::BIRTH,
                self::ABORTION
            ],
            'Eventos Administrativos' => [
                self::DEHORNING,
                self::TRANSFER,
                self::LOSS
            ],
            'Eventos Financieros' => [
                self::COST,
                self::QUOTATION,
                self::SLAUGHTERING,
                self::SALE
            ],
            'Eventos correctivos' => [
                self::RESTORE
            ]
        ];
    }
}
