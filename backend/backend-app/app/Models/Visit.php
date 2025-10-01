<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    use HasFactory;

    protected $fillable = [
      'appointment_id',
      'visit_date',
      'visit_time',
      'status',
      'confirm_method'
    ];

    /**
     * public function appointment() {
     *  return $this->belongsTo(Appointment::class);
     * }
     *
     *  public function notification() {
     * return $this->hasMany(Notification::class);
     * }
     */
    
}
