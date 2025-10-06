<?php

namespace Database\Seeders;

use App\Models\Doctor;
use Illuminate\Database\Seeder;

class DoctorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Doctor::create(['user_id' => 1, 'first_name'=>'Иван', 'last_name'=>'Иванов', 'middle_name'=>'Иванович', 'birth_date'=>'2000-01-01', 'phone'=>'89999991245']);
    }
}
