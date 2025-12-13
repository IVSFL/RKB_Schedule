<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;

class DoctorController extends Controller
{
    public function showAllDoctor(){
      $doctor = Doctor::all();

      $doctors = $doctor->map(function($doctor) {
        $doctor->phone = $doctor->user ? $doctor->user->phone : null;
        return $doctor;
      });

      return response()->json($doctors);
    }
}
