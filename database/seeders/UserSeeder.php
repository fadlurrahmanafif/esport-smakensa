<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $anggota = User::create([
            'id' => (string) Str::uuid(),
            'name' => 'anggota',
            'email' => 'anggota@gmail.com',
            'password' => Hash::make('anggota123'),
            'role' => 'anggota',
            'is_active' => true,
        ]);
        $anggota->assignRole('anggota');


        $anggota = User::create([
            'id' => (string) Str::uuid(),
            'name' => 'agus',
            'email' => 'agus@gmail.com',
            'password' => Hash::make('agus123'),
            'role' => 'anggota',
            'is_active' => true,
        ]);
        $anggota->assignRole('anggota');
    }
}
