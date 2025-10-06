<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::create(['role_id' => 1, 'email'=>'ivan123@gmail.ru', 'password' => '8192021', 'telegram_id'=>null]);
    }
}
