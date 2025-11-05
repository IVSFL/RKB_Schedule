<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\TelegramService;
use App\Models\Appointment;
use Carbon\Carbon;

class SendDailyAppointment extends Command
{
    protected $signature = 'notification:send-daily-appointment';
    protected $description = 'Автоматическая отправка уведомлений на завтра';

    public function handle(
      TelegramService $telegramService
    ) {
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
        }
      }
      return Command::SUCCESS;
    }
}
