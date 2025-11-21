<?php

namespace App\Http\Controllers;

use App\Services\MailService;

class MailController extends Controller
{
    public function send(MailService $mailService) {
      $mailService->sendTestEmail('ivsfl@gmail.com');

      return 'Письмо отправлено';
    }
}
