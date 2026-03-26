<?php

namespace Database\Factories;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'titulo'            => fake()->sentence(3), 
            'descripcion'       => fake()->paragraph(), 
            'fecha_vencimiento' => fake()->dateTimeBetween('now', '+1 month'), 
            'completado'        => false, 
            'user_id'           => User::all()->random()->id ?? User::factory(),
        ];
    }
}