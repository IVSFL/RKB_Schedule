<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Patient;
use App\Models\User;

class PatientSeeder extends Seeder
{
    public function run()
    {
        $u1 = User::where('phone', '70000000000')->first();
        $u2 = User::where('phone', '79000000004')->first();
        $u3 = User::where('phone', '79000000005')->first();
        $u4 = User::where('phone', '79000000006')->first();
        $u5 = User::where('phone', '79000000007')->first();

        Patient::create([
            'user_id' => $u1->id,
            'email' => 'ivan@mail.ru',
            'first_name' => 'Иван',
            'last_name' => 'Иванов',
            'middle_name' => 'Иванович',
            'birth_date' => '1985-06-15',
        ]);

        Patient::create([
            'user_id' => $u2->id,
            'email' => 'anna@mail.ru',
            'first_name' => 'Анна',
            'last_name' => 'Петрова',
            'middle_name' => 'Сергеевна',
            'birth_date' => '1990-02-20',
        ]);

        Patient::create([
            'user_id' => $u3->id,
            'email' => 'oleg@mail.ru',
            'first_name' => 'Олег',
            'last_name' => 'Смирнов',
            'middle_name' => 'Владимирович',
            'birth_date' => '1978-11-05',
        ]);

        Patient::create([
            'user_id' => $u4->id,
            'email' => 'maria@mail.ru',
            'first_name' => 'Мария',
            'last_name' => 'Кузнецова',
            'middle_name' => 'Ивановна',
            'birth_date' => '1995-07-30',
        ]);

        Patient::create([
            'user_id' => $u5->id,
            'email' => 'dmitriy@mail.ru',
            'first_name' => 'Дмитрий',
            'last_name' => 'Новиков',
            'middle_name' => 'Алексеевич',
            'birth_date' => '1982-03-12',
        ]);
    }
}
