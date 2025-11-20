<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class AdminController extends Controller
{
    public function startCommand(){
        $exitCode = Artisan::call('notification:send-daily-appointment');

        return response()->json([
            'message' => 'Command completed',
            'exit_code' => $exitCode,
        ]);
    }
}
