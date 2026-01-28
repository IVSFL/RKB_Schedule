<?php

namespace App\Http\Controllers;

use App\Models\EmailVerification;
use App\Models\User;
use App\Models\Notification;
use App\Services\MailService;
use Illuminate\Http\Request;

class MailController extends Controller
{
  public function testMail(MailService $mailService) {
    $mailService->sendTestEmail();
  }
  
  public function checkCode(Request $request, $userId)
  {
    $data = $request->validate([
      'code' => 'required',
      'email' => 'required|email',
    ]);
    $userCode = $data['code'];
    $email = $data['email'];

    $codeRecord = EmailVerification::where('user_id', $userId)->latest()->first();

    if (!$codeRecord) {
      return response()->json(['message' => 'Код не найден, запросите новый'], 404);
    }

    if ($codeRecord->expires_at < now()) {
      return response()->json(['message' => 'Код недействительный, запросите новый']);
    }

    if ($userCode != $codeRecord->code) {
      return response()->json(['message' => 'Код не верный'], 400);
    }

    $user = User::findOrFail($userId);
    $user->update([
      'email_verified_at' => now(),
    ]);

    $patient = $user->patient;
    $patient->update([
      'email' => $email,
    ]);

    $codeRecord->update([
      'is_verified' => true,
    ]);


    return response()->json([
      'success' => true,
      'message' => 'Почта подтверждена.',
    ], 200);
  }

  public function linkEmail(Request $request, MailService $mailService){
    $data = $request->validate([
      'email' => 'required|email|unique:patients,email',
      'user_id' => 'required', 
    ]);
    
    $email = $data['email'];
    $code = mt_rand(100000, 999999);
    
    EmailVerification::create([
      'user_id' => $data['user_id'],
      'code' => $code,
      'is_verified' => false,
      'expires_at' => now()->addMinutes(5),
    ]);

    $mailService->sendEmailVerificationCode($email, $code);

    return response()->json([
      'message' => 'Код подтверждения отправлен на вашу почту',
    ], 200);
  }

  public function confirmAppointment(string $token) {
    $this->handleToken($token, 'confirm');
    return redirect('http://localhost:8080/#/notification');
  }

  public function cancelAppointment(string $token) {
    $this->handleToken($token, 'cancel');
    return redirect('http://localhost:8080/#/notification');
  }

  private function handleToken(string $token, string $action) {
    if ($action === 'confirm') {

      $notification = Notification::where('content->confirm_token', $token)->first();

      if(!$notification) {
        abort(404, 'Invalid or expired token');
      }

      $appointment = $notification->appointment;
      $appointment->status = 'confirmed';
      $appointment->save();

    } else {

      $notification = Notification::where('content->cancel_token', $token)->first();

      if(!$notification) {
        abort(404, 'Invalid or expired token');
      }

      $appointment = $notification->appointment;
      $appointment->status = 'rejected';
      $appointment->save();

    }
  }
}
