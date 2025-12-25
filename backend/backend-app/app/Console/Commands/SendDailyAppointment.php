<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\TelegramService;
use App\Services\MailService;
use App\Models\Appointment;
use App\Models\Notification;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;

class SendDailyAppointment extends Command
{
    protected $signature = 'notification:send-daily-appointment';
    protected $description = 'Автоматическая отправка уведомлений на завтра';

    public function handle( TelegramService $telegramService, MailService $mailService) {
      $this->info('Отправка ежедневных уведомлений.');

      $tomorrow = Carbon::now()->addDay()->format('Y-m-d');

      $appointments = Appointment::with(['patient.user', 'doctor', 'appointmentType'])->whereDate('appointment_date', $tomorrow)->where('status', 'pending')->get();

      foreach($appointments as $appointment) {
        $notificationType = $appointment->patient->notification_type;
        $user = $appointment->patient->user;

        $this->line("Уведомление для {$appointment->patient->first_name} ({$notificationType})");

        Notification::create([
          'patient_id' => $appointment->patient->id,
          'appointment_id' => $appointment->id,
          'type' => $notificationType,
          'status' => 'sent',
          'sent_at' => now(),
          'content' => 'notification send'
        ]);



        switch($notificationType) {
          case "telegram":
            if(!$user->telegram_id) {
              $this->error("У пациента не привязан telegram");
              break;
            }
            $telegramService->sendAppointmentNotification($user->telegram_id, $appointment, );
            break;
          case "email":
            if(!$appointment->patient->email) {
              $this->error("У пациента не привязана электронная почта");
              break;
            }
            $mailService->sendAppointmentNotification($appointment->patient->email, $appointment);
        }
      }
      return Command::SUCCESS;
    }
}
