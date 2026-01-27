<?php

namespace App\Services;

use App\Models\Notification;
use Illuminate\Support\Facades\Mail;
use App\Services\FormatMessageService;
use Illuminate\Support\Str;
use Carbon\Carbon;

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

    // Токены для ссылок
    $confirmToken = Str::random(32);
    $cancelToken = Str::random(32);
    $expiresAt = Carbon::now()->addDay()->addHours(5)->format('d.m.Y H:i');

    Notification::create([
      'patient_id' => $appointment->patient->id,
      'appointment_id' => $appointment->id,
      'type' => 'email',
      'status' => 'sent',
      'content' => json_encode([
        'confirm_token' => $confirmToken,
        'cancel_token' => $cancelToken,
        'expires_at' => $expiresAt,
      ]),
      'sent_at' => now(),
    ]);

    $appointmentDate = Carbon::parse($appointment->appointment_date);
    $appointmentType = $appointment->appointmentType->name === 'initial_consultation' ? 'Первичная консультация' : 'Повторный прием';

    $data = [
      'patientName' => $appointment->patient->first_name . ' ' . $appointment->patient->last_name,
      'appointmentDate' => $appointmentDate->translatedFormat('d F Y'),
      'appointmentTime' => $appointment->appointment_start_time . ' - ' . $appointment->appointment_end_time,
      'doctorName' => $appointment->doctor->first_name . ' '. $appointment->doctor->last_name,
      'appointmentType' => $appointmentType,
      'confirmUrl' => url("api/confirm-appointment/{$confirmToken}"),
      'cancelUrl' => url("api/cancel-appointment/{$cancelToken}"),
      'expiresAt' => $expiresAt,
    ];

    Mail::send('emails.appointment-notification', $data, function ($message) use ($email, $appointmentDate) {
            $message->to($email)
                    ->subject('Напоминание о приеме ' . $appointmentDate->format('d.m.Y') . ' - РКБ');
        });
        return true;
    }

  private function sendMessage($email, $text)
  {
    Mail::raw($text, function ($message) use ($email) {
      $message->to($email)->subject('');
    });
  }
}
