<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class MitraFactory extends Factory
{
    public function definition(): array
    {
        return [
            'sobat_id' => $this->faker->uuid(),
            'nama' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'posisi' => $this->faker->jobTitle(),
            'alamat' => $this->faker->address(),
            'kecamatan' => $this->faker->city(),
            'tanggal_lahir' => $this->faker->date(),
            'hamil' => $this->faker->boolean(),
        ];
    }
}
