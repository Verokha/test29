<?php

namespace Database\Factories;

use App\Models\CarBrand;
use App\Models\CarModel;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Car>
 */
class CarFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'car_brand_id' => CarBrand::factory(),
            'car_model_id' => CarModel::factory(),
            'year' => fake()->year(),
            'mileage' => fake()->numberBetween(0, 200000),
            'color' => fake()->safeHexColor(),
            'user_id' => User::factory(),
        ];
    }
}
