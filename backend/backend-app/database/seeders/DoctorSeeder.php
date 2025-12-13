<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Doctor;
use App\Models\User;

class DoctorSeeder extends Seeder
{
    public function run()
    {
        $user = User::where('phone', '71111111111')->first();

        Doctor::create([
            'user_id' => $user->id,
            'first_name' => 'Алексей',
            'last_name' => 'Морозов',
            'middle_name' => 'Павлович',
        ]);
    }
}
