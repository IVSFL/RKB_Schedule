<?php

namespace App\Services;

use Illuminate\Support\Facades\Mail;

class MailService {
  public function sendTestEmail($to) {
    Mail::raw('Тестовое письмо от IVSFL', function ($message) use ($to) {
      $message->to($to)->subject('Тестовое письмо');
    });
  }
}