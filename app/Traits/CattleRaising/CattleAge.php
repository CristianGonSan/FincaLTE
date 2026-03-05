<?php

namespace App\Traits\CattleRaising;

use Illuminate\Support\Carbon;

trait CattleAge
{
    public function getAge(): string
    {
        if (!$this->birth_date) {
            return 'Edad desconocida.';
        }

        $age = Carbon::parse($this->birth_date)->diff(Carbon::now());

        $parts = [];

        if ($age->y > 0) {
            $parts[] = $age->y . ' ' . ($age->y === 1 ? 'Año' : 'Años');
        }

        if ($age->m > 0) {
            $parts[] = $age->m . ' ' . ($age->m === 1 ? 'Mes' : 'Meses');
        }

        if ($age->d > 0 || empty($parts)) {
            $parts[] = $age->d . ' ' . ($age->d === 1 ? 'Día' : 'Días');
        }

        // Si no hay partes (ej. fecha es hoy mismo)
        if (empty($parts)) {
            return 'Recién Nacid' . ($this->sex === 'm' ? 'o' : 'a');
        }

        // Unir con "y" antes de los días si hay más de un componente
        if (count($parts) > 1) {
            $last = array_pop($parts);
            return implode(' ', $parts) . ' y ' . $last;
        }

        return $parts[0];
    }
}
