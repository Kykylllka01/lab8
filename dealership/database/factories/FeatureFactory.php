<?php

namespace Database\Factories;

use App\Models\Feature;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Feature>
 */
class FeatureFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $options = [
            ['name' => 'Люк', 'desc' => 'Панорамный люк с электроприводом'],
            ['name' => 'Подогрев руля', 'desc' => 'Трехступенчатый подогрев'],
            ['name' => 'Кожаный салон', 'desc' => 'Натуральная кожа высшего сорта'],
            ['name' => 'Камера 360', 'desc' => 'Система кругового обзора'],
            ['name' => 'Автопилот', 'desc' => 'Ассистент вождения 2 уровня'],
            ['name' => 'Зимний пакет', 'desc' => 'Подогрев всех сидений и лобового стекла'],
        ];
        
        $item = fake()->randomElement($options);

        return [
            'feature_name' => $item['name'],
            'description' => $item['desc'],
        ];
    }
}
