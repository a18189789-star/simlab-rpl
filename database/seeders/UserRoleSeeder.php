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
            ['email' => 'laboran@simlab.test'],
            [
                'nis_nip' => 'NIP-19880101',
                'name' => 'Laboran RPL',
                'password' => Hash::make('password'),
                'role' => 'laboran',
            ]
        );

        User::updateOrCreate(
            ['email' => 'siswa1@simlab.test'],
            [
                'nis_nip' => 'NIS-2026001',
                'name' => 'Siswa RPL 1',
                'password' => Hash::make('password'),
                'role' => 'siswa',
            ]
        );

        User::updateOrCreate(
            ['email' => 'siswa2@simlab.test'],
            [
                'nis_nip' => 'NIS-2026002',
                'name' => 'Siswa RPL 2',
                'password' => Hash::make('password'),
                'role' => 'siswa',
            ]
        );
    }
}