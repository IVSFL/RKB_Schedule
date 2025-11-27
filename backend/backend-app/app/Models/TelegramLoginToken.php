<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TelegramLoginToken extends Model
{
  use HasFactory;

  protected $fillable = [
    'telegram_id',
    'token',
    'expires_at'
  ];

  protected $casts = [
    'expires_at' => 'datetime'
  ];
}
