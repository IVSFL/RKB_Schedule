<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
      'user_id',
      'first_name',
      'last_name',
      'middle_name',
      'birth_date',
      'email',
      'notification_type',
      'confirmed_at',
      'confirmed_by'
    ];

    public function user() {
      return $this->belongsTo(User::class);
    }

    public function appointment() {
      return $this->hasMany(Appointment::class);
    }

    public function notification() {
      return $this->hasMany(Notification::class);
    }
}
