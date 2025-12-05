<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\TelegramService;
use App\Services\MailService;
use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;

class SendDailyAppointment extends Command
{
    protected $signature = 'notification:send-daily-appointment';
    protected $description = 'Автоматическая отправка уведомлений на завтра';

    public function handle( TelegramService $telegramService, MailService $mailService) {
      $this->info('Отправка ежедневных уведомлений.');

      $tomorrow = Carbon::now()->addDay()->format('Y-m-d');

      $appointments = Appointment::with(['patient.user', 'doctor'])->whereDate('appointment_date', $tomorrow)->where('status', 'confirmed')->get();

      foreach($appointments as $appointment) {
        $notificationType = $appointment->patient->notification_type;
        $user = $appointment->patient->user;

        $this->line("Уведомление для {$appointment->patient->first_name} ({$notificationType})");

        if($user->telegram_id ?? null) {
          $success = $telegramService->sendAppointmentNotification(
            $user->telegram_id,
            $appointment
          );
        } else if($user->patient->email ?? null) {
          $email = $user->patient->email;
          $success = $mailService->sendAppointmentNotification(
            $email,
            $appointment,
          );
        }
      }
      return Command::SUCCESS;
    }
}
