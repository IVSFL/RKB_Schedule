<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
      'name'
    ];

    public function room() {
      return $this->hasMany(Office::class);
    }

    public function appointment(){
      return $this->hasMany(Appointment::class);
    }
}
