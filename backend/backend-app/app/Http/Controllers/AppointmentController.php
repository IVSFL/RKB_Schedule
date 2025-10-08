<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class AppointmentController extends Controller
{
  public function showAllAppointment()
  {
    $appointment = Appointment::with(['patient', 'doctor', 'notifications'])->get();

    return response()->json(['appointments' => $appointment], 200);
  }

  public function showOneAppointment($id)
  {
    $appointment = Appointment::with(['patient', 'doctor', 'notifications'])->findOrFail($id);

    return response()->json(['appointment' => $appointment], 200);
  }

  public function createAppointment(Request $request)
  {
    $data = $request->validate([
      'patient_id' => 'required|exists:patients,id',
      'doctor_id' => 'required|exists:doctors,id',
      'department_id' => 'nullable|exists:departments,id',
      'office_id' => 'nullable|exists:offices,id',
      'type_id' => 'required|exists:appointment_types,id',
      'appointment_date' => 'required|date',
      'appointment_start_time' => 'required|date_format:H:i',
      'appointment_end_time' => 'required|date_format:H:i',
    ]);

    $appointment = Appointment::create(array_merge($data, [
      'requested_at' => now(),
    ]));

    return response()->json(['appointment created' => $appointment], 201);
  }

  public function updateAppointment(Request $request, $id)
  {
    $appointment = Appointment::findOrFail($id);

    $data = $request->validate([
      'status' => 'required|in:pending,confirmed,rejected,completed,missed',
      'confirmed_at' => 'nullable|date',
      'appointment_date' => 'nullable|date',
      'completed_at' => 'nullable|date'
    ]);

    $appointment->update($data);

    return response()->json(['appointment updated' => $appointment], 200);
  }

  public function deleteAppointment($id)
  {
    $appointment = Appointment::findOrFail($id);
    $appointment->delete();

    return response()->json(['message' => 'appointment deleted'], 200);
  }

  private const START_WORK = '08:00';
  private const END_WORK = '15:00';
  private const SLOT_DURATION = 15;

  public function getAvailableDate() {
    $dates = [];
    $today = Carbon::today();

    for($i = 0; count($dates) < 5; $i++) {
      $date = $today->copy()->addDays($i);

      if($date->isWeekend()) continue;

      if($this->getAvailableFreeSlot($date)->isNotEmpty()) {
        $dates[] = $date->toDateString();
      }
    }
    return response()->json($dates);
  }

  public function getAvailableTime(Request $request){
    $date = Carbon::parse($request->query('date'));
    $slots = $this->getAvailableFreeSlot($date);

    return response()->json($slots);
  }

  private function getAvailableFreeSlot(Carbon $date) {
    $start = Carbon::createFromTimeString(self::START_WORK);
    $end = Carbon::createFromTimeString(self::END_WORK);

    $booked = Appointment::whereDate('appointment_date', $date)
      ->pluck('appointment_start_time')
      ->map(fn($t) => Carbon::parse($t)->format('H:i'))
      ->toArray();
    
    $available = collect();

    while($start < $end) {
      $startTime = $start->format('H:i');
      $endTime = $start->copy()->addMinutes(self::SLOT_DURATION)->format('H:i');

      if(!in_array($startTime, $booked)) {
        $available->push([
          'start_time' => $startTime,
          'end_time' => $endTime
        ]);
      }
      $start->addMinutes(self::SLOT_DURATION);
    }
    return $available;
  }

  public function getAppointmentPatient($patientId) {
    $appointment = Appointment::with(['doctor.user'])->where('patient_id', $patientId)->orderBy('appointment_date')->get();

    return response()->json($appointment);
  }

  public function getAppointmentDoctor($doctorId) {
    $appointment = Appointment::with(['patient.user'])->where('doctor_id', $doctorId)->orderBy('appointment_date')->get();

    return response()->json($appointment);
  }
}
