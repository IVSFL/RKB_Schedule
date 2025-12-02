<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\User;
use App\Models\TelegramLoginToken;
use App\Services\TelegramService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class TelegramController extends Controller
{
  protected $telegramService;

  public function __construct(TelegramService $telegramService)
  {
    $this->telegramService = $telegramService;
  }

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
      } elseif (str_starts_with($messageText, '/login')) {
        $this->handleLoginCommand($telegramId);
      } else {
        $this->telegramService->sendMessage($telegramId, "Команда не распознана");
      }
    } catch (\Exception $e) {
      Log::channel('telegram')->error('Telegram handle error: ' . $e->getMessage(), [
        'exception' => $e,
        'telegram_id' => $telegramId
      ]);

      $this->telegramService->sendMessage($telegramId, "Произошла ошибка");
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
        $this->telegramService->sendMessage($telegramId, $responseText);

        Log::channel('telegram')->info('Telegram success', [
          'patient_id' => $patientId,
          'telegram_id' => $telegramId
        ]);
      } else {
        $errorText = "Пользователь не найден (ID: {$patientId})";
        $this->telegramService->sendMessage($telegramId, $errorText);

        Log::channel('telegram')->warning('Patient not founded', [
          'patient_id' => $patientId,
          'telegram_id' => $telegramId
        ]);
      }
    } else {
      $this->telegramService->sendMessage($telegramId, "Используйте команду /start {user_id}");
    }
  }

  private function handleLoginCommand($telegramId)
  {
    $user = User::where("telegram_id", $telegramId)->first();
    if(!$user) {
      $this->telegramService->sendMessage(
        $telegramId,
        'Аккаунт не привязан.',
      );
      return;
    }

    $keyboard = [
      'inline_keyboard' => [
        [
          [
            'text' => 'Войти в личный кабинет',
            'web_app' => [
              'url' => 'https://rkb.profchaos.ru/front/#/login/telegram'
            ]
          ]
        ]
      ]
    ];

    $this->telegramService->sendMessage(
      $telegramId, 
      'Для входа нажмите на кнопку',
      $keyboard,
    );
  }
}
