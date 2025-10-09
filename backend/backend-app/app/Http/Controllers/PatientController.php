<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Doctor;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function confirmPatient($patientId, $doctorId) {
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
}
