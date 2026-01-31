<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {

        User::create([
            'login' => 'Admin',
            'password' => Hash::make('KorokNET'),
            'full_name' => 'Администратор Системы',
            'phone' => '8(99)123-45-67',
            'email' => 'admin@koro4ki.ru',
            'role' => 'admin',
        ]);

        User::create([
            'login' => 'testuser',
            'password' => Hash::make('password123'),
            'full_name' => 'Иванов Иван Иванович',
            'phone' => '8(91)234-56-78',
            'email' => 'test@example.com',
            'role' => 'user',
        ]);

        Course::create([
            'name' => 'Основы алгоритмизации и программирования',
            'description' => 'Изучение базовых алгоритмов и принципов программирования',
        ]);

        Course::create([
            'name' => 'Основы веб-дизайна',
            'description' => 'Создание современных и удобных веб-интерфейсов',
        ]);

        Course::create([
            'name' => 'Основы проектирования баз данных',
            'description' => 'Проектирование и оптимизация реляционных баз данных',
        ]);
    }
}
