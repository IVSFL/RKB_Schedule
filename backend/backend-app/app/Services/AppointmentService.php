<?php 

namespace App\Services;

use App\Models\Appointment;

class AppointmentService
{
  public function createDuringRegistered(array $data){
    Appointment::create([
      'patient_id' => $data['patient_id'],
      'doctor_id'=> $data['doctor_id'],
      'department_id'=> 1,
      'office_id'=> 1,
      'type_id'=> $data['type_id'],
      'appointment_date'=>  $data['appointment_date'],
      'appointment_start_time'=> $data['appointment_start_time'],
      'appointment_end_time'=> $data['appointment_end_time'],
    ]);
  }
}