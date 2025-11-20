<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\UserRole;

class UserSeeder extends Seeder
{
    public function run()
    {
        $patientRoleId = UserRole::where('name', 'patient')->first()->id;
        $doctorRoleId  = UserRole::where('name', 'doctor')->first()->id;
        $adminRoleId  = UserRole::where('name', 'admin')->first()->id;

        User::create([
            'role_id' => $doctorRoleId,
            'email' => 'doctor@mail.ru',
            'password' => bcrypt('password'),
            'telegram_id' => 'doctor_tg_1',
        ]);

        User::create([
            'role_id' => $adminRoleId,
            'email' => 'admin@mail.ru',
            'password' => bcrypt('password'),
        ]);

        User::create([
            'role_id' => $patientRoleId,
            'email' => 'ivan@mail.ru',
            'password' => bcrypt('password'),
        ]);

        User::create([
            'role_id' => $patientRoleId,
            'email' => 'anna@mail.ru',
            'password' => bcrypt('password'),
        ]);

        User::create([
            'role_id' => $patientRoleId,
            'email' => 'oleg@mail.ru',
            'password' => bcrypt('password'),
        ]);

        User::create([
            'role_id' => $patientRoleId,
            'email' => 'maria@mail.ru',
            'password' => bcrypt('password'),
        ]);

        User::create([
            'role_id' => $patientRoleId,
            'email' => 'dmitriy@mail.ru',
            'password' => bcrypt('password'),
        ]);
    }
}
