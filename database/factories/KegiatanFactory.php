<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class KegiatanFactory extends Factory
{
    public function definition(): array
    {
        $mulai = $this->faker->dateTimeBetween('-1 month', '+1 month');
        $selesai = (clone $mulai)->modify('+' . rand(1, 10) . ' days');

        return [
            'nama' => $this->faker->sentence(3),
            'tanggal_mulai' => $mulai,
            'tanggal_selesai' => $selesai,
        ];
    }
}
