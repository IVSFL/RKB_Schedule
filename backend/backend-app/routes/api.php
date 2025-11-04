<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\OfficeController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\TelegramController;
use App\Models\Appointment;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Эндпоинты для регистрация\логина
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);
Route::post('loginTG', [AuthController::class, 'loginTG']);

// Токен
Route::middleware('auth:sanctum')->group(function() {
  Route::get('checkToken', [AuthController::class, 'checkToken']);
  Route::post('/logout', [AuthController::class, 'logout']);
});

// Эндпоинты для отделений
Route::get('departments', [DepartmentController::class, 'showAllDepartment']);
Route::get('departments/{id}', [DepartmentController::class, 'showOneDepartment']);
Route::post('departments', [DepartmentController::class, 'createDepartment']);
Route::put('departments/{id}', [DepartmentController::class, 'updateDepartment']);
Route::delete('departments/{id}', [DepartmentController::class, 'deleteDepartment']);

// Эндпоинты для кабинетов
Route::get('office', [OfficeController::class, 'showAllRoom']);
Route::get('office/{id}', [OfficeController::class, 'showOneRoom']);
Route::post('office', [OfficeController::class, 'createRoom']);
Route::put('office/{id}', [OfficeController::class, 'updateRoom']);
Route::delete('office/{id}', [OfficeController::class, 'deleteRoom']);

// Эндпоинты для заявок
Route::get('appointments', [AppointmentController::class, 'showAllAppointment']);
Route::get('appointments/{id}', [AppointmentController::class, 'showOneAppointment']);
Route::post('appointments', [AppointmentController::class, 'createAppointment']);
Route::put('appointments/{id}', [AppointmentController::class, 'updateAppointment']);
Route::delete('appointments/{id}', [AppointmentController::class, 'deleteAppointment']);
Route::get('/available_date', [AppointmentController::class, 'getAvailableDate']);
Route::get('/available_time', [AppointmentController::class, 'getAvailableTime']);
Route::get('appointments/patient/{id}', [AppointmentController::class, 'getAppointmentPatient']);
Route::get('appointments/doctor/{id}', [AppointmentController::class, 'getAppointmentDoctor']);

//Эндпоинты для пациента
Route::put('patient/confirm/{patientId}/{doctorId}', [PatientController::class, 'confirmPatient']);
Route::get('patients/confirm', [PatientController::class, 'showConfirmPatient']);
Route::put('patients/notification-type/{id}/{system}', [PatientController::class, 'editNotificationType']);
Route::get('patients/notification-type/{id}', [PatientController::class, 'getNotificationType']);



// Эндпоинты дял Telegram
Route::post('/telegram/webhook', [TelegramController::class, 'handle']);