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
      'status',
      'requested_at',
      'confirmed_at',
      'appointment_date'
    ];

    public function patient() {
      return $this->belongsTo(Patient::class);
    }

    public function doctor() {
      return $this->belongsTo(Doctor::class);
    }

    public function visits() {
      return $this->hasMany(Visit::class);
    }
}
