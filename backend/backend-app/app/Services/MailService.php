<?php

namespace App\Services;

use Illuminate\Support\Facades\Mail;
use App\Services\FormatMessageService;

class MailService
{
  private $formatMessageService;

  public function __construct(FormatMessageService $formatMessageService){
    $this->formatMessageService = $formatMessageService;
  }
  public function sendTestEmail()
  {
    $testEmail = 'ivsfl2022@gmail.com'; //тестовый адрес

    Mail::raw('Тестовое письмо от IVSFL', function ($message) use ($testEmail) {
      $message->to($testEmail)->subject('Тестовое письмо');
    });
  }

  public function sendEmailVerificationCode($email, $code)
  {
    $text = "Ваш код подтверждения: {$code} \n Он действует 10 минут.";
    $this->sendMessage($email, $text);
  }

  public function sendAppointmentNotification($email, $appointment)
  {
    $text = $this->formatMessageService->formatNotificationMessage($appointment);
    return $this->sendMessage($email, $text);
  }

  private function sendMessage($email, $text)
  {
    Mail::raw($text, function ($message) use ($email) {
      $message->to($email)->subject('');
    });
  }
}
