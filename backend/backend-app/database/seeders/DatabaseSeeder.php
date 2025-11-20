<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
      $this->call([
        UserRoleSeeder::class,
        AppointmentTypeSeeder::class,
        DepartmentSeeder::class,
        OfficeSeeder::class,
        UserSeeder::class,
        DoctorSeeder::class,
        AdminSeeder::class,
        PatientSeeder::class,
        AppointmentSeeder::class,
      ]);
    }
}
