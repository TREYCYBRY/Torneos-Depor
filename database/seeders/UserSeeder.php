<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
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
        User::create([
            'name' => 'Admin Organizador',
            'email' => 'admi@gmail.com',
            'password' => Hash::make('123456789'),
            'rol' => 'Organizador',
        ]);
        User::create([
            'name' => 'Jugador Participante',
            'email' => 'jugador@gmail.com',
            'password' => Hash::make('123456789'),
            'rol' => 'Participante',
        ]);

    }
}
