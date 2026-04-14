<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Администратор',
            'login' => 'admin',
            'full_name' => 'Администратор Системы',
            'phone' => '+7(999)-999-99-99',
            'email' => 'admin@bookworm.local',
            'password' => Hash::make('bookworm'),
            'role' => 'admin',
        ]);
        
        // Тестовый пользователь
        User::create([
            'name' => 'Иван Петров',
            'login' => 'ivan',
            'full_name' => 'Петров Иван Сергеевич',
            'phone' => '+7(123)-456-78-90',
            'email' => 'ivan@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);
    }
}