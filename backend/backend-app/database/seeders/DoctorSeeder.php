<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Doctor;
use App\Models\User;

class DoctorSeeder extends Seeder
{
    public function run()
    {
        $user = User::where('email', 'doctor@mail.ru')->first();

        Doctor::create([
            'user_id' => $user->id,
            'first_name' => 'Алексей',
            'last_name' => 'Морозов',
            'middle_name' => 'Павлович',
            'birth_date' => '2000-01-01',
            'phone' => '79990001122',
        ]);
    }
}