<?php

namespace Database\Factories;

use App\Models\Brand;
use App\Models\Car;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Car>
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
            'brand_id' => Brand::factory(),
            'model' => fake()->word() . ' ' . fake()->numberBetween(1, 9),
            'manufacture_year' => fake()->numberBetween(2015, date('Y')),
            'price' => fake()->randomFloat(2, 10000, 100000),
            'foto' => fake()->imageUrl(640, 480, 'cars', true, 'Faker'),
        ];
    }
}
