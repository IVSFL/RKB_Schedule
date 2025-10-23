<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;


class TelegramController extends Controller
{
  public function handle(Request $request)
  {
    $data = $request->all();

    Log::channel('telegram')->info('Telegram webhook: ', $data);


    if (!isset($data['message']['text']) || !isset($data['message']['chat']['id'])) {
      Log::channel('telegram')->warning('Invalid telegram data ', $data);
      return response()->json(['message' => 'Invalid data'], 400);
    }

    $messageText = $data['message']['text'];
    $telegramId = $data['message']['chat']['id'];

    try {
      if (str_starts_with($messageText, '/start')) {
        $this->handleStartCommand($messageText, $telegramId);
      } else {
        $this->sendTelegramMessage($telegramId, "Команда не распознана");
      }
    } catch (\Exception $e) {
      Log::channel('telegram')->error('Telegram handle error: ' . $e->getMessage(), [
        'exception' => $e,
        'telegram_id' => $telegramId
      ]);

      $this->sendTelegramMessage($telegramId, "Произошла ошибка");
    }
    return response()->json(['status' => 'ok']);
  }

  private function handleStartCommand($messageText, $telegramId)
  {
    $parts = explode(' ', $messageText);

    if (count($parts) === 2) {
      $patientId = $parts[1];
      $patient = Patient::find($patientId);

      if ($patient && $patient->user()) {
        $patient->user->telegram_id = $telegramId;
        $patient->user->save();

        $responseText = "Telegram привязан к учетной записи (ID: {$patientId})";
        $this->sendTelegramMessage($telegramId, $responseText);

        Log::channel('telegram')->info('Telegram success', [
          'patinet_id' => $patientId,
          'telegram_id' => $patientId
        ]);
      } else {
        $errorText = "пользователь не найден (ID: {$patientId})";
        $this->sendTelegramMessage($telegramId, $errorText);

        Log::channel('telegram')->warning('Patient not founded', [
          'patient_id' => $patientId,
          'telegram_id' => $telegramId
        ]);
      }
    } else {
      $this->sendTelegramMessage($telegramId, "Используйте комманду /start {user_id}");
    }
  }

  private function sendTelegramMessage($chatId, $text)
  {
    $token = env("TELEGRAM_BOT_TOKEN");

    if (!$token) {
      Log::channel('telegram')->error('Telegram bot token not found');
      return;
    }

    $url = "https://api.telegram.org/bot{$token}/sendMessage";

    try {
      $response = Http::timeout(10)->post($url, [
        "chat_id" => $chatId,
        'text' => $text,
      ]);

      Log::channel('telegram')->info('Telegram API response:', [
        'chat_id' => $chatId,
        'text_sent' => $text,
        'response_status' => $response->status(),
        'response_body' => $response->json() ?? $response->body()
      ]);

      if (!$response->successful()) {
        Log::channel('telegram')->error('Telegram API error:', [
          'status' => $response->status(),
          'body' => $response->body()
        ]);
      }

    } catch (\Exception $e) {
      Log::channel('telegram')->error('Telegram send message error: ' . $e->getMessage(), [
        'chat_id' => $chatId,
        'text' => $text
      ]);
    }
  }
}
