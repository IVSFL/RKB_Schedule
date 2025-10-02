<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
      'patient_id',
      'appointment_id',
      'type',
      'status',
      'scheduled_at',
      'sent_at',
      'content'
    ];

    public function patient() {
      return $this->belongsTo(Patient::class);
    }

    public function appointment() {
      return $this->belongsTo(Appointment::class);
    }
}
