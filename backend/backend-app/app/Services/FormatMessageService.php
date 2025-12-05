<?php

namespace App\Services;

use Carbon\Carbon;


class FormatMessageService {
  public function formatNotificationMessage($appointment) {
    $patientName = $appointment->patient->first_name . ' ' . $appointment->patient->last_name;
    $appointmentDate = Carbon::parse($appointment->appointment_date)->format('d.m.Y');
    $appointmentTime = Carbon::parse($appointment->appointment_start_time)->format('H:i');

    return "Напоминание о визите. {$patientName}, напоминаем что {$appointmentDate} в {$appointmentTime} у вас прием у врача. Если придете ответьте на это сообщение!";
  }
}