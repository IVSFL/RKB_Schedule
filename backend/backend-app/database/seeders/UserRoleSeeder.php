<?php

namespace Database\Seeders;

use App\Models\UserRole;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
      UserRole::create(['name' => 'patient']);
      UserRole::create(['name' => 'doctor']);
      UserRole::create(['name' => 'admin']);
    }
}
