<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Admin;
use App\Models\EmailVerification;
use App\Models\TelegramLoginToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Log;
use App\Services\AppointmentService;
use App\Services\TelegramService;

class AuthController extends Controller
{
  // Регистрация
  public function register(Request $request)
  {
    $data = $request->validate([
      //Поля для таблицы Users
      'role_id' => 'required|exists:user_roles,id',
      // 'email' => 'required|email|unique:users',
      'phone' => 'unique:users,phone|min:11|max:11',
      'telegram_id' => 'nullable|unique:users',
      'password' => 'required|string|min:6',

      // Поля для таблицы Patients
      'first_name' => 'required_if:role,patient|max:255',
      'last_name' => 'required_if:role,patient|max:255',
      'middle_name' => 'required_if:role,patient|max:255',
      'birth_date' => 'required_if:role,patient|date',

      //Поля для таблицы Doctor
      'first_name_doctor' => 'required_if:role,doctor|max:255',
      'last_name_doctor' => 'required_if:role,doctor|max:255',
      'middle_name_doctor' => 'required_if:role,doctor|max:255',
      'birth_date_doctor' => 'required_if:role,doctor|date',

    ]);

    $user = User::create([
      'role_id' => $data['role_id'],
      'phone' => $data['phone'],
      'telegram_id' => null,
      'password' => Hash::make($data['password']),
    ]);

    $userId = null;
    if ($data['role_id'] == 1) {
      $patient = Patient::create([
        'user_id' => $user->id,
        'first_name' => $data['first_name'],
        'last_name' => $data['last_name'],
        'middle_name' => $data['middle_name'],
        'birth_date' => $data['birth_date'],
      ]);
      $userId = $patient->id;
    } elseif ($data['role_id'] == 2) {
      $doctor = Doctor::create([
        'user_id' => $user->id,
        'first_name' => $data['first_name_doctor'],
        'last_name' => $data['last_name_doctor'],
        'middle_name' => $data['middle_name_doctor'],
        'birth_date' => $data['birth_date_doctor'],
      ]);
      $userId = $doctor->id;
    }

    // $code = mt_rand(100000, 999999);
    // EmailVerification::create([
    //   'user_id' => $user->id,
    //   'code' => $code,
    //   'is_verified' => false,
    //   'expires_at' => now()->addMinutes(10),
    // ]);

    // $mailService->sendEmailVerificationCode($user->email, $code);

    $token = $user->createToken('auth_token')->plainTextToken;

    $relatedInfo = $this->getRelatedInfo($user);

    return response()->json([
      'success' => true,
      'user' => [
        'user_id' => $user->id,
        'email' => $user->email,
        'role' => $user->role ? $user->role->name : null,
      ],
      'related' => $relatedInfo,
      'profile_id' => $userId,
      'token' => $token
    ]);
  }

  public function registerPatient(Request $request, AppointmentService $appointmentService)
  {
    $userData = $request->validate([
      'password' => 'required|min:6',
      'first_name' => 'required|string',
      'last_name' => 'required|string',
      'middle_name' => 'required|string',
      "phone" => 'required|unique:users,phone|string',
      "birth_date" => 'required',
    ]);

    $appointmentData = $request->validate([
      "doctor_id" => "required",
      "type_id" => "required",
      "appointment_date" => "required",
      "appointment_start_time" => "required",
      "appointment_end_time" => "required",
    ]);

    Log::info('Phone', ['phone' => $userData['phone']]);

    $user = User::create([
      'role_id' => 1,
      'phone' => $userData['phone'],
      'telegram_id' => null,
      'password' => Hash::make($userData['password']),
    ]);

    $patient = Patient::create([
      'user_id' => $user->id,
      'first_name' => $userData['first_name'],
      'last_name' => $userData['last_name'],
      'middle_name' => $userData['middle_name'],
      'birth_date' => $userData['birth_date'],
    ]);

    $appointmentData['patient_id'] = $patient->id;

    $appointmentService->createDuringRegistered($appointmentData);

    $token = $user->createToken('auth_token')->plainTextToken;

    $relatedInfo = $this->getRelatedInfo($user);

    return response()->json([
      'success' => true,
      'user' => [
        'user_id' => $user->id,
        'email' => $user->email,
        'role' => 'patient',
      ],
      'related' => $relatedInfo,
      'profile_id' => $patient->id,
      'token' => $token
    ]);
  }

  public function registerAdmin(Request $request)
  {
    $data = $request->validate([
      'email' => 'required|email|unique:users',
      'password' => 'required|min:12',
      'last_name' => 'required',
      'first_name' => 'required',
      'middle_name' => 'required',
    ]);

    $user = User::create([
      'role_id' => 3,
      'email' => $data['email'],
      'telegram_id' => null,
      'password' => Hash::make($data['password']),
    ]);

    $admin = Admin::create([
      'user_id' => $user->id,
      'last_name' => $data['last_name'],
      'first_name' => $data['first_name'],
      'middle_name' => $data['middle_name'],
    ]);

    return response()->json(['message' => 'Admin created'], 201);
  }
  // логин, пока что на email и пароле
  public function login(Request $request)
  {
    $data = $request->validate([
      'phone' => 'required',
      'password' => 'required|string',
    ]);

    $user = User::with(['role', 'patient', 'doctor'])->where('phone', $data['phone'])->first();

    if (!$user || !Hash::check($data['password'], $user->password)) {
      throw ValidationException::withMessages([
        'phone' => ['Неверный номер телефона или пароль'],
      ]);
    }

    $token = $user->createToken('auth_token')->plainTextToken;

    $relatedInfo = $this->getRelatedInfo($user);

    return response()->json([
      'success' => true,
      'user' => [
        'user_id' => $user->id,
        'email' => $user->email,
        'role' => $user->role ? $user->role->name : null,
      ],
      'related' => $relatedInfo,
      'token' => $token
    ]);
  }

  public function telegramLogin(Request $request)
  {
    $data = $request->validate(['token' => 'required|string']);
    $token = $data['token'];

    $record = TelegramLoginToken::where('token', $token)->first();

    if (!$record) {
      return response()->json(['message' => 'Ссылка не найдена.'], 404);
    }
    if ($record->expires_at < now()) {
      $record->delete();
      return response()->json(['message' => 'Время действия ссылки истекло, получите новую.'], 401);
    }

    $telegramId = $record->telegram_id;
    $user = User::where('telegram_id', $telegramId)->first();

    if (!$user) {
      return response()->json(['message' => 'Ваш аккаунт не привязан к приложению.'], 402);
    }
    $record->delete();

    $token = $user->createToken('auth_token')->plainTextToken;

    $relatedInfo = $this->getRelatedInfo($user);

    return response()->json([
      'success' => true,
      'user' => [
        'user_id' => $user->id,
        'email' => $user->email,
        'role' => $user->role ? $user->role->name : null,
      ],
      'related' => $relatedInfo,
      'token' => $token
    ]);
  }

  public function telegramWebAppLogin(Request $request, TelegramService $telegramService)
  {
    $data = $request->validate([
      'initData' => 'required|string',
    ]);
    $initData = $data['initData'];
    $botToken = env('TELEGRAM_BOT_TOKEN');

    try {
      $userData = $telegramService->validateTelegramInitData($initData, $botToken);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'error' => 'Invalid telegram signature',
        'message' => $e->getMessage(),
      ], 401);
    }

    $tgUser = json_decode($userData['user'], true);

    if (!$tgUser || !isset($tgUser['id'])) {
      return response()->json([
        'success' => false,
        'error' => 'Telegram user data missing',
      ], 400);
    }

    $telegramId = $tgUser['id'];

    $user = User::where('telegram_id', $telegramId)->first();
    if (!$user) {
      return response()->json([
        'success' => false,
        'error' => 'No such user',
      ], 404);
    }

    $token = $user->createToken('auth_token')->plainTextToken;
    $relatedInfo = $this->getRelatedInfo($user);

    return response()->json([
      'success' => true,
      'user' => [
        'user_id' => $user->id,
        'role'    => $user->role ? $user->role->name : null,
      ],
      'related' => $relatedInfo,
      'token' => $token,
    ]);
  }

  public function checkToken(Request $request)
  {
    return response()->json($request->user());
  }

  public function logout(Request $request)
  {
    $request->user()->currentAccessToken()->delete();

    return response()->json(['message' => 'Logged out']);
  }

  private function getRelatedInfo(User $user)
  {
    $relatedInfo = null;

    if ($user->role && $user->role->name == 'patient' && $user->patient) {
      $relatedInfo = [
        'id' => $user->patient->id,
      ];
    } elseif ($user->role && $user->role->name == 'doctor' && $user->doctor) {
      $relatedInfo = [
        'id' => $user->doctor->id,
      ];
    } elseif ($user->role && $user->role->name === 'admin' && $user->admin) {
      $relatedInfo = [
        'id' => $user->admin->id,
      ];
    }

    return $relatedInfo;
  }
}
