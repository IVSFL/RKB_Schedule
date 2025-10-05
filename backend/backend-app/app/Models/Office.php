<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Office extends Model
{
    use HasFactory;
    protected $fillable = [
      'department_id',
      'number'
    ];

    public function department() {
      return $this->belongsTo(Department::class);
    }

    public function appointment(){
      return $this->hasMany(Appointment::class);
    }
}
