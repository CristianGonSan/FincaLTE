<?php

namespace Database\Seeders;

use App\Models\CattleRaising\Breed;
use Illuminate\Database\Seeder;


class BreedSeeder extends Seeder
{
    public function run()
    {
        $breeds = [
            [
                'name' => 'Holstein',
                'description' => 'Raza lechera originaria de los Países Bajos, reconocida por su alta producción de leche.'
            ],
            [
                'name' => 'Jersey',
                'description' => 'Raza lechera pequeña pero muy eficiente, conocida por su leche rica en grasa.'
            ],
            [
                'name' => 'Angus',
                'description' => 'Raza de carne escocesa, valorada por su carne tierna y de alta calidad.'
            ],
            [
                'name' => 'Hereford',
                'description' => 'Raza de carne inglesa, conocida por su resistencia y adaptabilidad.'
            ],
            [
                'name' => 'Brahman',
                'description' => 'Raza de origen indio, muy resistente al calor y enfermedades.'
            ],
            [
                'name' => 'Charolais',
                'description' => 'Raza francesa de carne, conocida por su rápido crecimiento y gran tamaño.'
            ],
            [
                'name' => 'Simmental',
                'description' => 'Raza suiza de doble propósito: leche y carne.'
            ],
            [
                'name' => 'Limousin',
                'description' => 'Raza francesa de carne, reconocida por su musculatura y rendimiento en canal.'
            ],
            [
                'name' => 'Shorthorn',
                'description' => 'Raza británica utilizada tanto para carne como para leche.'
            ],
            [
                'name' => 'Girolando',
                'description' => 'Raza brasileña derivada del cruce entre Gir y Holstein, adaptada al trópico.'
            ],
            [
                'name' => 'Guernsey',
                'description' => 'Raza lechera británica conocida por su leche rica en beta-caroteno.'
            ],
            [
                'name' => 'Normando',
                'description' => 'Raza francesa de doble propósito, muy utilizada en sistemas mixtos.'
            ],
            [
                'name' => 'Senepol',
                'description' => 'Raza desarrollada en el Caribe, reconocida por su docilidad y adaptabilidad.'
            ],
            [
                'name' => 'Beefmaster',
                'description' => 'Raza de carne originaria de EE.UU., seleccionada por productividad y rusticidad.'
            ],
            [
                'name' => 'Nelore',
                'description' => 'Raza cebuina muy común en América del Sur, especialmente en Brasil.'
            ],
            [
                'name' => 'Brangus',
                'description' => 'Cruce entre Brahman y Angus, combina rusticidad y calidad de carne.'
            ],
            [
                'name' => 'Braford',
                'description' => 'Cruce entre Brahman y Hereford, adaptada a climas cálidos.'
            ],
            [
                'name' => 'Montbéliarde',
                'description' => 'Raza francesa de doble propósito, conocida por su leche de calidad para quesos.'
            ],
            [
                'name' => 'Blonde d\'Aquitaine',
                'description' => 'Raza francesa de carne, reconocida por su desarrollo muscular.'
            ],
            [
                'name' => 'Tarentaise',
                'description' => 'Raza francesa de montaña, utilizada para leche y carne.'
            ]
        ];

        foreach ($breeds as $breed) {
            Breed::create($breed);
        }
    }
}
