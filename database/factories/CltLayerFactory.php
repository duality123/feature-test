<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\CltLayer;
use App\Models\CltLayup;

class CltLayerFactory extends Factory
{
    protected $model = CltLayer::class;

    public function definition(): array
    {
        return [
            'layer_order' => $this->faker->numberBetween(1, 10),
            'thickness'   => $this->faker->randomFloat(2, 1, 50),
            'width'       => $this->faker->randomFloat(2, 10, 300),
            'angle'       => $this->faker->numberBetween(0, 180),
            'layup_id'    => CltLayup::factory(),
        ];
    }
}
