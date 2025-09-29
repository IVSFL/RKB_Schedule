<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
  // Регистрация
  public function register(Request $request)
  {
    $data = $request->validate([
      'first_name' => 'required|max:255',
      'last_name' => 'required|max:255',
      'middle_name' => 'required|max:255',
      'birth_date' => 'required',
      'phone' => 'required|min:11|max:11|unique:users',
      'email' => 'required|email|unique:users',
      'telegram_id' => 'nullable',
      'password' => 'required|string|min:6',
    ]);

    $user = User::create([
      'first_name' => $data['first_name'],
      'last_name' => $data['last_name'],
      'middle_name' => $data['middle_name'],
      'birth_date' => $data['birth_date'],
      'phone' => $data['phone'],
      'email' => $data['email'],
      'telegram_id' => null,
      'password' => Hash::make($data['password']),
    ]);

    return response()->json(['user' => $user], 201);
  }

  // логин, пока что на email и пароле
  public function login(Request $request) {
    $data = $request->validate([
      'email' => 'required|email',
      'password' => 'required|string',
    ]);

    $user = User::where('email', $data['email'])->first();

    if(!$user || !Hash::check($data['password'], $user->password)) {
      throw ValidationException::withMessages([
        'email' => ['Неверный email или пароль'],
      ]);
    }

    return response()->json(['user' => $user], 200);

  }
}
