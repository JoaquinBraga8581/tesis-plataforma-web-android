<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Tipo; 
class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Test',
            'surname' => 'User',
            'email' => 'a@a',
            'password' => Hash::make('a'),
            'rol' => 2,
            'nacionalidad' => 1,
            'telefono' => '123456789'
        ]);
    }
}
