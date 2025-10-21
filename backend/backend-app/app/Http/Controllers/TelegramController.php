<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use Illuminate\Support\Facades\Http;


class TelegramController extends Controller
{
  public function handle(Request $request) {
    $data = $request->all();

    if(!isset($data['message']['text']) || !isset($data['message']['chat']['id'])) {
      return response()->json(['message' => 'Invalid data'], 400);
    }

    $messageText = $data['message']['text'];
    $telegramId = $data['message']['chat']['id'];

    if(str_starts_with($messageText, '/start')) {
      $parts = explode(' ', $messageText);

      if(count($parts) === 2) {
        $patientId = $parts[1];

        $patient = Patient::find($patientId);

        if($patient && $patient->user) {
          $patient->user->telegram_id = $telegramId;
          $patient->user->save();

          $this->sendTelegramMessage($telegramId, "Telegram успешно привязан, к учетной записи");
        } else {
          $this->sendTelegramMessage($telegramId, "Пользователь не найден");
        }
      }
    }
    return response()->json(['status' => 'ok']);
  }

  private function sendTelegramMessage($chatId, $text) {
    $token = env("TELEGRAM_BOT_TOKEN");
    $url = "https://api.telegram.org/bot{$token}/sendMessage";

    Http::post($url, [
      "chat_id" => $chatId,
      'text' => $text,
    ]);
  }
}
