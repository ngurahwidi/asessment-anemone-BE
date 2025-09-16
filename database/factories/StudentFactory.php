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
            'nis' => $this->faker->unique()->numerify('2025####'),
            'nama_lengkap' => $this->faker->name(),
            'tanggal_lahir' => $this->faker->date(),
            'kelas' => $this->faker->randomElement(['X IPA 1', 'X IPA 2', 'XI IPS 1']),
            'alamat' => $this->faker->address(),
            'status' => 'aktif',
        ];
    }
}
