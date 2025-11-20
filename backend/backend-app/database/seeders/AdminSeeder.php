<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use App\Models\User;

class AdminSeeder extends Seeder
{
  public function run()
  {
    $user = User::where('email', 'admin@mail.ru')->first();

    Admin::create([
      'user_id' => $user->id,
      'first_name' => 'Игорь',
      'last_name' => 'Теплов',
      'middle_name' => 'Андреевич',
    ]);
  }
}
