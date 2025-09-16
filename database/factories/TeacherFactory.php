<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Teacher>
 */
class TeacherFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'nip' => $this->faker->unique()->numerify('1980####'),
            'nama_lengkap' => $this->faker->name(),
            'mata_pelajaran' => $this->faker->randomElement(['Matematika', 'IPA', 'Bahasa Inggris']),
            'nomor_telepon' => $this->faker->phoneNumber(),
            'status' => 'aktif',
        ];
    }
}
