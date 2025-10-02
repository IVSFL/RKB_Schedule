<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class AppointmentController extends Controller
{
    public function showAllAppointment() {
      $appointment = Appointment::with(['patient', 'doctor', 'notifications'])->get();

      return response()->json(['appointments' => $appointment], 200);
    }

    public function showOneAppointment($id) {
      $appointment = Appointment::with(['patient', 'doctor', 'notifications'])->findOrFail($id);

      return response()->json(['appointment' => $appointment], 200);
    }

    public function createAppointment(Request $request) {
      $data = $request->validate([
        'patient_id' => 'required|exists:patients,id',
        'doctor_id' => 'required|exists:doctors,id',
        'department_id' => 'nullable|exists:departments,id',
        'room_id' => 'nullable|exists:rooms,id'
      ]);

      $appointment = Appointment::create(array_merge($data, [
        'requested_at' => now(),
      ]));

      return response()->json(['appointment created' => $appointment], 201);
    }

    public function updateAppointment(Request $request, $id){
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

    public function deleteAppointment($id){
      $appointment = Appointment::findOrFail($id);
      $appointment->delete();

      return response()->json(['message' =>'appointment deleted'], 200);
    }
}
