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
        $adminRoleId   = UserRole::where('name', 'admin')->first()->id;

        User::create([
            'role_id' => $doctorRoleId,
            'phone' => '71111111111',
            'password' => bcrypt('password'),
            'telegram_id' => 'doctor_tg_1',
        ]);

        User::create([
            'role_id' => $adminRoleId,
            'phone' => '79999999999',
            'password' => bcrypt('password'),
        ]);

        User::create([
            'role_id' => $patientRoleId,
            'phone' => '70000000000',
            'password' => bcrypt('password'),
        ]);

        User::create([
            'role_id' => $patientRoleId,
            'phone' => '79000000004',
            'password' => bcrypt('password'),
        ]);

        User::create([
            'role_id' => $patientRoleId,
            'phone' => '79000000005',
            'password' => bcrypt('password'),
        ]);

        User::create([
            'role_id' => $patientRoleId,
            'phone' => '79000000006',
            'password' => bcrypt('password'),
        ]);

        User::create([
            'role_id' => $patientRoleId,
            'phone' => '79000000007',
            'password' => bcrypt('password'),
        ]);
    }
}
