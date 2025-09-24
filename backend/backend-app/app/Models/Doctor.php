<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasFactory;

    protected $fillable = [
      'user_id'
    ];

    public function user() {
      return $this->belongsTo(user::class);
    }

    public function appointment() {
      return $this->hasMany(Appointment::class);
    }
}
