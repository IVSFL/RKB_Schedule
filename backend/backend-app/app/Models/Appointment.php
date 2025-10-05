<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use PhpParser\Node\Expr\FuncCall;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
      'patient_id',
      'doctor_id',
      'department_id',
      'room_id',
      'status',
      'requested_at',
      'confirmed_at',
      'appointment_date',
      'completed_at'
    ];

    public function patient() {
      return $this->belongsTo(Patient::class);
    }

    public function doctor() {
      return $this->belongsTo(Doctor::class);
    }

    public function department() {
      return $this->belongsTo(Department::class);
    }

    public function office() {
      return $this->belongsTo(Office::class);
    }

    public function notification() {
      return $this->belongsTo(Notification::class);
    }

    public function appointmentType(){
      return $this->belongsTo(AppointmentType::class);
    }
}
