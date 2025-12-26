<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'nis' => fake()->unique()->numerify('#########'),
            'classroom' => fake()->randomElement(['7A', '7B', '8A', '8B', '9A', '9B', '10A', '10B', '11A', '11B', '12A', '12B']),
            'asrama' => fake()->randomElement(['Al-Falah', 'Al-Hikmah', 'Ar-Rahman', 'As-Salam']),
            'phone' => fake()->phoneNumber(),
            'status' => fake()->randomElement(['Aktif', 'Alumni', 'Keluar']),
        ];
    }
}
