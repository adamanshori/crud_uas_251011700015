<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin: username admin / password admin123
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator',
                'email' => 'admin@kereta-eropa.local',
                'password' => Hash::make('admin123'),
            ]
        );

        $this->call(JadwalKeretaSeeder::class);
    }
}
