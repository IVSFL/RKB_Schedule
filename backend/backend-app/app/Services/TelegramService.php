<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class TelegramService
{
  private $token;

  public function __construct()
  {
    $this->token = env("TELEGRAM_BOT_TOKEN");

    if (!$this->token) {
      Log::channel('telegram')->error('Telegram vot token not founded');
      throw new \Exception('Telegram bot token is empty');
    }
  }

  public function validateTelegramInitData(string $initData, string $botToken): array
  {
    parse_str($initData, $data);

    if (!isset($data['hash'])) {
      throw new \Exception("No hash in initData");
    }

    $hash = $data['hash'];
    unset($data['hash']);

    ksort($data);

    $checkString = '';
    foreach ($data as $key => $value) {
      $checkString .= "$key=$value\n";
    }
    $checkString = rtrim($checkString, "\n");

    $secretKey = hash('sha256', $botToken, true);
    $calculatedHash = hash_hmac('sha256', $checkString, $secretKey);

    if (!hash_equals($calculatedHash, $hash)) {
      throw new \Exception("Invalid Telegram WebApp hash");
    }

    return $data;
  }


  // Отправка сообщения
  public function sendMessage($chatId, $text, $keyboard = null)
  {
    $url = "https://api.telegram.org/bot{$this->token}/sendMessage";

    try {
      $payload = [
        'chat_id' => $chatId,
        'text' => $text,
        'parse_mode' => 'HTML',
      ];

      if ($keyboard) {
        $payload['reply_markup'] = json_encode($keyboard);
      }

      $response = HTTP::withOptions(['verify' => false])->timeout(10)->post($url, $payload);


      Log::channel('telegram')->info('Telegram response API', [
        'chat_id' => $chatId,
        'text_send' => $text,
        'response_status' => $response->status(),
        'response_body' => $response->json() ?? $response->body()
      ]);

      if (!$response->successful()) {
        Log::channel('telegram')->error('Telegram API error', [
          'status' => $response->status(),
          'body' => $response->body()
        ]);
        return false;
      }

      return true;
    } catch (\Exception $e) {
      Log::channel('telegram')->error('Telegram send message error: ' . $e->getMessage(), [
        'chat_id' => $chatId,
        'text' => $text
      ]);
      return false;
    }
  }

  // Отправка уведомления о визите
  public function sendAppointmentNotification($chatId, $appointment)
  {
    $message = $this->formatNotificationMessage($appointment);
    return $this->sendMessage($chatId, $message);
  }

  // Формирование сообщения о визите
  private function formatNotificationMessage($appointment)
  {
    $patientName = $appointment->patient->first_name . ' ' . $appointment->patient->last_name;
    $appointmentDate = Carbon::parse($appointment->appointment_date)->format('d.m.Y');
    $appointmentTime = Carbon::parse($appointment->appointment_start_time)->format('H:i');

    return "Напоминание о визите. {$patientName}, напоминаем что {$appointmentDate} в {$appointmentTime} у вас прием у врача. Если придете ответьте на это сообщение или выберите команду!";
  }
}
