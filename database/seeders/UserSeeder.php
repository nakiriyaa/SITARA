<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@mail.com'], // cek email unik
            [
                'name' => 'Admin',
                'password' => Hash::make('Admin123'), // password terenkripsi
            ]
        );
    }
}
