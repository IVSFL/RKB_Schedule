<?php

namespace App\Http\Controllers;

use App\Models\EmailVerification;
use App\Models\User;
use App\Services\MailService;
use Illuminate\Http\Request;

class MailController extends Controller
{
  public function testMail(MailService $mailService) {
    $mailService->sendTestEmail();
  }
  
  public function checkCode(Request $request, $userId)
  {
    $UserCode = $request->input('code');

    $codeRecord = EmailVerification::where('user_id', $userId)->latest()->first();

    if (!$codeRecord) {
      return response()->json(['message' => 'Код не найден, запросите новый'], 404);
    }

    if ($codeRecord->expires_at < now()) {
      return response()->json(['message' => 'Код недействительный, запросите новый']);
    }

    if ($UserCode != $codeRecord->code) {
      return response()->json(['message' => 'Код не верный'], 400);
    }



    $user = User::findOrFail($userId);
    $user->update([
      'email_verified_at' => now(),
    ]);

    $codeRecord->update([
      'is_verified' => true,
    ]);

    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
      'success' => true,
      'message' => 'Почта подтверждена, регистрация закончена',
      'user' => $user,
      'user_id' => $userId,
      'token' => $token,
    ], 200);
  }

  public function resendCode($userId, MailService $mailService) {
    $user = User::findOrFail($userId);

    if($user->email_verified_at) {
      return response()->json(['message' => 'Почта уже подтверждена']);
    }

    $code = mt_rand(100000, 999999);
    EmailVerification::create([
      'user_id' => $userId,
      'code' => $code,
      'is_verified' => false,
      'expires_at' => now()->addMinutes(10),
    ]);

    $mailService->sendEmailVerificationCode($user->email, $code);

    return response()->json([
      'success' => true,
      'message' => 'На ваш email отправлен код подтверждения',
      'user_id' => $user->id,
    ], 201);
  }
}
