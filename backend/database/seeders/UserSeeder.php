<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@laesquina.cl',
            'password' => Hash::make('admin123'),
            'role' => 'admin'
        ]);

        
        User::create([
            'name' => 'Cajero 1',
            'email' => 'cajero@laesquina.cl',
            'password' => Hash::make('cajero123'),
            'role' => 'cajero'
        ]);

        
        User::create([
            'name' => 'Bodeguero 1',
            'email' => 'bodeguero@laesquina.cl',
            'password' => Hash::make('bodeguero123'),
            'role' => 'bodeguero'
        ]);
    }
}