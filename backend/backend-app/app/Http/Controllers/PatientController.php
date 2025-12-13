<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Doctor;
use Illuminate\Http\Request;

class PatientController extends Controller
{
  public function confirmPatient($patientId, $doctorId)
  {
    $patient = Patient::findOrFail($patientId);
    $doctor = Doctor::findOrFail($doctorId);

    $fullName = implode('', [
      $doctor->last_name,
      $doctor->first_name,
      $doctor->middle_name,
    ]);

    $patient->update([
      'confirmed_at' => now(),
      'confirmed_by' => $fullName
    ]);

    return response()->json($patient);
  }

  public function showAllPatient() {
    $patient = Patient::all();

    $patients = $patient->map(function($patient) {
      $patient->phone = $patient->user ? $patient->user->phone : null;
      return $patient;
    });

    return response()->json($patients);
  }

  public function showConfirmPatient()
  {
    $patient = Patient::whereNotNull('confirmed_at')->with('user')->select('id', 'last_name', 'first_name', 'middle_name', 'user_id')->get();

    $patients = $patient->map(function ($patient) {
      $patient->phone = $patient->user ? $patient->user->phone : null;
      return $patient;
    });
    return response()->json($patients);
  }

  public function editNotificationType($id, $system)
  {
    $patient = Patient::findOrFail($id);
    $patient->update([
      'notification_type' => $system,
      'updated_at' => now(),
    ]);

    return response()->json(['message' => 'updated success']);
  }

  public function getNotificationType($id)
  {
    $system = Patient::findOrFail($id)->notification_type;

    return response()->json($system);
  }
}
