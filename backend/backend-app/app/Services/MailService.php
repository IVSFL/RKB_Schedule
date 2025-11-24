<?php

namespace App\Services;

use Illuminate\Support\Facades\Mail;

class MailService
{
  public function sendTestEmail()
  {
    $testEmail = 'ivsfl2022@gmail.com'; // <-- тестовый адрес

    Mail::raw('Тестовое письмо от IVSFL', function ($message) use ($testEmail) {
      $message->to($testEmail)->subject('Тестовое письмо');
    });
  }

  public function sendEmailVerificationCode($email, $code)
  {
    $text = "Ваш код подтверждения: {$code} \n Он действует 10 минут.";
    Mail::raw($text, function ($message) use ($email) {
      $message->to($email)->subject('Код подтверждения');
    });
  }
}
