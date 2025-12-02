<?php

use App\Http\Controllers\AdminController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\OfficeController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\TelegramController;
use App\Models\Appointment;
use App\Http\Controllers\MailController;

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
Route::get('test-mail', [MailController::class, 'testMail']);
Route::get('/check-env', function() {
  dd(env('TELEGRAM_BOT_TOKEN'));
});

Route::post('/check-code/{userId}', [MailController::class, 'checkCode']);
Route::get('/email/resend/{userId}', [MailController::class, 'resendCode']);

Route::post('auth/telegram-login', [AuthController::class, 'telegramLogin']);
Route::post('/auth/telegram-webapp-login', [AuthController::class, 'telegramWebAppLogin']);

Route::get('/send-test-mail', [MailController::class, 'send']);

// Эндпоинты для регистрация\логина
Route::post('register-patient', [AuthController::class,'registerPatient']);

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);
Route::post('loginTG', [AuthController::class, 'loginTG']);
Route::post('/telegram/webhook', [TelegramController::class, 'handle']);


Route::post('appointments', [AppointmentController::class, 'createAppointment']);
Route::get('/available_date', [AppointmentController::class, 'getAvailableDate']);
Route::get('/available_time', [AppointmentController::class, 'getAvailableTime']);

Route::middleware('auth:sanctum')->group(function () {
  Route::get('/checkToken', [AuthController::class, 'checkToken']);
  Route::post('/logout', [AuthController::class, 'logout']);


  Route::middleware('role:patient')->prefix('patient')->group(function () {
    Route::get('appointments/patient/{id}', [AppointmentController::class, 'getAppointmentPatient']);
    Route::put('patients/notification-type/{id}/{system}', [PatientController::class, 'editNotificationType']);
    Route::get('patients/notification-type/{id}', [PatientController::class, 'getNotificationType']);


  });

  Route::middleware('role:doctor')->prefix('doctor')->group(function () {
    Route::get('appointments/doctor/{id}', [AppointmentController::class, 'getAppointmentDoctor']);
    Route::put('appointments/{id}', [AppointmentController::class, 'updateAppointment']);
    Route::put('appointments/{id}', [AppointmentController::class, 'updateAppointment']);

    Route::put('patient/confirm/{patientId}/{doctorId}', [PatientController::class, 'confirmPatient']);
    Route::get('patients/confirm', [PatientController::class, 'showConfirmPatient']);
  });

  Route::middleware('role:admin')->prefix('admin')->group(function () {
    Route::post('register/admin', [AuthController::class, 'registerAdmin']);

    Route::get('departments', [DepartmentController::class, 'showAllDepartment']);
    Route::get('departments/{id}', [DepartmentController::class, 'showOneDepartment']);
    Route::post('departments', [DepartmentController::class, 'createDepartment']);
    Route::put('departments/{id}', [DepartmentController::class, 'updateDepartment']);
    Route::delete('departments/{id}', [DepartmentController::class, 'deleteDepartment']);

    Route::get('office', [OfficeController::class, 'showAllRoom']);
    Route::get('office/{id}', [OfficeController::class, 'showOneRoom']);
    Route::post('office', [OfficeController::class, 'createRoom']);
    Route::put('office/{id}', [OfficeController::class, 'updateRoom']);
    Route::delete('office/{id}', [OfficeController::class, 'deleteRoom']);

    Route::get('start-command', [AdminController::class, 'startCommand']);
  });

  Route::middleware('role:admin, doctor')->prefix('menagment')->group(function () {

  });
});


// Токен
// Route::middleware('auth:sanctum')->group(function() {
//   Route::get('/checkToken', [AuthController::class, 'checkToken']);
//   Route::post('/logout', [AuthController::class, 'logout']);
// });

// Эндпоинты для отделений
// Route::get('departments', [DepartmentController::class, 'showAllDepartment']);
// Route::get('departments/{id}', [DepartmentController::class, 'showOneDepartment']);
// Route::post('departments', [DepartmentController::class, 'createDepartment']);
// Route::put('departments/{id}', [DepartmentController::class, 'updateDepartment']);
// Route::delete('departments/{id}', [DepartmentController::class, 'deleteDepartment']);

// // Эндпоинты для кабинетов
// Route::get('office', [OfficeController::class, 'showAllRoom']);
// Route::get('office/{id}', [OfficeController::class, 'showOneRoom']);
// Route::post('office', [OfficeController::class, 'createRoom']);
// Route::put('office/{id}', [OfficeController::class, 'updateRoom']);
// Route::delete('office/{id}', [OfficeController::class, 'deleteRoom']);

// // Эндпоинты для заявок
// Route::get('appointments', [AppointmentController::class, 'showAllAppointment']);
// Route::get('appointments/{id}', [AppointmentController::class, 'showOneAppointment']);
// Route::post('appointments', [AppointmentController::class, 'createAppointment']);
// Route::put('appointments/{id}', [AppointmentController::class, 'updateAppointment']);
// Route::delete('appointments/{id}', [AppointmentController::class, 'deleteAppointment']);
// Route::get('/available_date', [AppointmentController::class, 'getAvailableDate']);
// Route::get('/available_time', [AppointmentController::class, 'getAvailableTime']);
// Route::get('appointments/patient/{id}', [AppointmentController::class, 'getAppointmentPatient']);
// Route::get('appointments/doctor/{id}', [AppointmentController::class, 'getAppointmentDoctor']);

// //Эндпоинты для пациента
// Route::put('patient/confirm/{patientId}/{doctorId}', [PatientController::class, 'confirmPatient']);
// Route::get('patients/confirm', [PatientController::class, 'showConfirmPatient']);
// Route::put('patients/notification-type/{id}/{system}', [PatientController::class, 'editNotificationType']);
// Route::get('patients/notification-type/{id}', [PatientController::class, 'getNotificationType']);



// // Эндпоинты дял Telegram
// Route::post('/telegram/webhook', [TelegramController::class, 'handle']);