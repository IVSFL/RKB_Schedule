<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailVerification extends Model
{
    use HasFactory;

    protected $fillable = [
      'user_id',
      'code',
      'is_verified',
      'expires_at'
    ];

    protected $casts = [
      'expires_at' => 'datetime',
      'is_verified' => 'boolean',
    ];

    public function user(){
      return $this->belongsTo(User::class);
    }
}
