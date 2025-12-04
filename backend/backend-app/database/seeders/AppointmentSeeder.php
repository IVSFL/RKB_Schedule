<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\AppointmentType;

class AppointmentSeeder extends Seeder
{
    public function run()
    {
        $doctor = Doctor::first();
        $type1 = AppointmentType::where('name', 'initial_consultation')->first()->id;
        $type2 = AppointmentType::where('name', 'return_visit')->first()->id;

        $p1 = Patient::where('last_name', 'Иванов')->first();
        $p2 = Patient::where('last_name', 'Петрова')->first();
        $p3 = Patient::where('last_name', 'Смирнов')->first();
        $p4 = Patient::where('last_name', 'Кузнецова')->first();
        $p5 = Patient::where('last_name', 'Новиков')->first();

        // Неделя 1 (13–19 октября)
        Appointment::create([
            'patient_id' => $p1->id,
            'doctor_id' => $doctor->id,
            'department_id' => 1,
            'office_id' => 1,
            'type_id' => $type1,
            'status' => 'pending',
            'appointment_date' => '2025-12-01',
            'appointment_start_time' => '10:00:00',
            'appointment_end_time' => '10:30:00',
        ]);

        Appointment::create([
            'patient_id' => $p1->id,
            'doctor_id' => $doctor->id,
            'department_id' => 1,
            'office_id' => 1,
            'type_id' => $type1,
            'status' => 'pending',
            'appointment_date' => '2025-12-01',
            'appointment_start_time' => '11:00:00',
            'appointment_end_time' => '11:30:00',
        ]);

        Appointment::create([
            'patient_id' => $p1->id,
            'doctor_id' => $doctor->id,
            'department_id' => 1,
            'office_id' => 1,
            'type_id' => $type1,
            'status' => 'pending',
            'appointment_date' => '2025-12-02',
            'appointment_start_time' => '12:00:00',
            'appointment_end_time' => '12:30:00',
        ]);

        Appointment::create([
            'patient_id' => $p2->id,
            'doctor_id' => $doctor->id,
            'department_id' => 1,
            'office_id' => 1,
            'type_id' => $type2,
            'status' => 'rejected',
            'appointment_date' => '2025-12-02',
            'appointment_start_time' => '11:00:00',
            'appointment_end_time' => '11:30:00',
        ]);

        Appointment::create([
            'patient_id' => $p3->id,
            'doctor_id' => $doctor->id,
            'department_id' => 1,
            'office_id' => 1,
            'type_id' => $type1,
            'status' => 'complited',
            'appointment_date' => '2025-12-03',
            'appointment_start_time' => '12:00:00',
            'appointment_end_time' => '12:30:00',
        ]);

        Appointment::create([
            'patient_id' => $p4->id,
            'doctor_id' => $doctor->id,
            'department_id' => 1,
            'office_id' => 1,
            'type_id' => $type2,
            'status' => 'missed',
            'appointment_date' => '2025-12-03',
            'appointment_start_time' => '09:30:00',
            'appointment_end_time' => '10:00:00',
        ]);

        Appointment::create([
            'patient_id' => $p5->id,
            'doctor_id' => $doctor->id,
            'department_id' => 1,
            'office_id' => 1,
            'type_id' => $type1,
            'status' => 'pending',
            'appointment_date' => '2025-12-04',
            'appointment_start_time' => '14:00:00',
            'appointment_end_time' => '14:30:00',
        ]);

        Appointment::create([
            'patient_id' => $p1->id,
            'doctor_id' => $doctor->id,
            'department_id' => 1,
            'office_id' => 1,
            'type_id' => $type2,
            'status' => 'confirmed',
            'appointment_date' => '2025-12-04',
            'appointment_start_time' => '15:00:00',
            'appointment_end_time' => '15:30:00',
        ]);

        // Неделя 2 (20–26 октября)
        Appointment::create([
            'patient_id' => $p2->id,
            'doctor_id' => $doctor->id,
            'department_id' => 1,
            'office_id' => 1,
            'type_id' => $type1,
            'status' => 'rejected',
            'appointment_date' => '2025-12-05',
            'appointment_start_time' => '10:30:00',
            'appointment_end_time' => '11:00:00',
        ]);

        Appointment::create([
            'patient_id' => $p3->id,
            'doctor_id' => $doctor->id,
            'department_id' => 1,
            'office_id' => 1,
            'type_id' => $type2,
            'status' => 'complited',
            'appointment_date' => '2025-12-05',
            'appointment_start_time' => '09:00:00',
            'appointment_end_time' => '09:30:00',
        ]);

        Appointment::create([
            'patient_id' => $p4->id,
            'doctor_id' => $doctor->id,
            'department_id' => 1,
            'office_id' => 1,
            'type_id' => $type1,
            'status' => 'complited',
            'appointment_date' => '2025-12-05',
            'appointment_start_time' => '13:00:00',
            'appointment_end_time' => '13:30:00',
        ]);

        Appointment::create([
            'patient_id' => $p5->id,
            'doctor_id' => $doctor->id,
            'department_id' => 1,
            'office_id' => 1,
            'type_id' => $type2,
            'status' => 'missed',
            'appointment_date' => '2025-12-08',
            'appointment_start_time' => '10:00:00',
            'appointment_end_time' => '10:30:00',
        ]);

        Appointment::create([
            'patient_id' => $p1->id,
            'doctor_id' => $doctor->id,
            'department_id' => 1,
            'office_id' => 1,
            'type_id' => $type1,
            'status' => 'confirmed',
            'appointment_date' => '2025-12-08',
            'appointment_start_time' => '15:00:00',
            'appointment_end_time' => '15:30:00',
        ]);

        // Неделя 3 (27 октября – 2 ноября)
        Appointment::create([
            'patient_id' => $p2->id,
            'doctor_id' => $doctor->id,
            'department_id' => 1,
            'office_id' => 1,
            'type_id' => $type1,
            'status' => 'pending',
            'appointment_date' => '2025-12-09',
            'appointment_start_time' => '11:00:00',
            'appointment_end_time' => '11:30:00',
        ]);

        Appointment::create([
            'patient_id' => $p3->id,
            'doctor_id' => $doctor->id,
            'department_id' => 1,
            'office_id' => 1,
            'type_id' => $type2,
            'status' => 'pending',
            'appointment_date' => '2025-12-09',
            'appointment_start_time' => '09:00:00',
            'appointment_end_time' => '09:30:00',
        ]);

        Appointment::create([
            'patient_id' => $p4->id,
            'doctor_id' => $doctor->id,
            'department_id' => 1,
            'office_id' => 1,
            'type_id' => $type1,
            'status' => 'rejected',
            'appointment_date' => '2025-12-10',
            'appointment_start_time' => '12:30:00',
            'appointment_end_time' => '13:00:00',
        ]);

        Appointment::create([
            'patient_id' => $p5->id,
            'doctor_id' => $doctor->id,
            'department_id' => 1,
            'office_id' => 1,
            'type_id' => $type2,
            'status' => 'rejected',
            'appointment_date' => '2025-12-10',
            'appointment_start_time' => '15:00:00',
            'appointment_end_time' => '15:30:00',
        ]);
    }
}
