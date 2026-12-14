<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserRoleSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@simlab.test'],
            [
                'name' => 'Kepala Lab',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'petugas@simlab.test'],
            [
                'name' => 'Asisten Lab',
                'password' => Hash::make('password'),
                'role' => 'petugas',
            ]
        );

        User::updateOrCreate(
            ['email' => 'siswa@simlab.test'],
            [
                'name' => 'Siswa RPL',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );
    }
}