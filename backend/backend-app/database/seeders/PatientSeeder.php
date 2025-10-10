<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Patient;
use App\Models\User;

class PatientSeeder extends Seeder
{
    public function run()
    {
        $u1 = User::where('email', 'ivan@mail.ru')->first();
        $u2 = User::where('email', 'anna@mail.ru')->first();
        $u3 = User::where('email', 'oleg@mail.ru')->first();
        $u4 = User::where('email', 'maria@mail.ru')->first();
        $u5 = User::where('email', 'dmitriy@mail.ru')->first();

        Patient::create([
            'user_id' => $u1->id,
            'first_name' => 'Иван',
            'last_name' => 'Иванов',
            'middle_name' => 'Иванович',
            'birth_date' => '1985-06-15',
            'phone' => '79101112233',
        ]);

        Patient::create([
            'user_id' => $u2->id,
            'first_name' => 'Анна',
            'last_name' => 'Петрова',
            'middle_name' => 'Сергеевна',
            'birth_date' => '1990-02-20',
            'phone' => '79102223344',
        ]);

        Patient::create([
            'user_id' => $u3->id,
            'first_name' => 'Олег',
            'last_name' => 'Смирнов',
            'middle_name' => 'Владимирович',
            'birth_date' => '1978-11-05',
            'phone' => '79103334455',
        ]);

        Patient::create([
            'user_id' => $u4->id,
            'first_name' => 'Мария',
            'last_name' => 'Кузнецова',
            'middle_name' => 'Ивановна',
            'birth_date' => '1995-07-30',
            'phone' => '+79104445566',
        ]);

        Patient::create([
            'user_id' => $u5->id,
            'first_name' => 'Дмитрий',
            'last_name' => 'Новиков',
            'middle_name' => 'Алексеевич',
            'birth_date' => '1982-03-12',
            'phone' => '79105556677',
        ]);
    }
}
