<?php

namespace Database\Factories\CattleRaising;

use App\Models\CattleRaising\CattleWeightHistory;
use App\Models\CattleRaising\Cattle;
use App\Enums\CattleRaising\CattleWeightHistory\Type;
use Illuminate\Database\Eloquent\Factories\Factory;

class CattleWeightHistoryFactory extends Factory
{
    protected $model = CattleWeightHistory::class;

    public function definition(): array
    {
        return [
            'cattle_id' => 1, // Relación con modelo Cattle
            'weight' => $this->faker->randomFloat(3, 100.000, 800.000), // Peso en kg con 3 decimales
            'weighing_date' => $this->faker->date(),
            'type' => $this->faker->randomElement(Type::cases()), // Si estás usando enum nativo de PHP 8.1+
            'notes' => $this->faker->optional()->sentence(),
        ];
    }
}
