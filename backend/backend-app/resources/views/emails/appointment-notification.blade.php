@extends('emails.layout')

@section('content')
    <p>{{ $patientName }},</p>
    
    <p>Напоминаем, что у вас запланирован прием в Республиканском клинической больнице:</p>
    
    <div class="appointment-card">
        <h3>📅 Детали приема</h3>
        <p><strong>Дата:</strong> {{ $appointmentDate }}</p>
        <p><strong>Время:</strong> {{ $appointmentTime }}</p>
        <p><strong>Врач:</strong> {{ $doctorName }}</p>
        <p><strong>Тип приема:</strong> {{ $appointmentType }}</p>
        @if($officeNumber)
        <p><strong>Кабинет:</strong> №{{ $officeNumber }}</p>
        @endif
    </div>
    
    @if($appointmentStatus === 'pending')
    <p><strong>Пожалуйста, подтвердите или отмените вашу запись:</strong></p>
    
    <div style="text-align: center; margin: 30px 0;">
        <a href="{{ $confirmUrl }}" class="button">✅ Подтвердить визит</a>
        <a href="{{ $cancelUrl }}" class="button button-danger">Отменить визит</a>
    </div>
    
    <div class="info-box">
        <p><strong>Альтернативные способы:</strong></p>
        <ul>
            <li>Для подтверждения перейдите по ссылке: <br><small>{{ $confirmUrl }}</small></li>
            <li>Для отмены перейдите по ссылке: <br><small>{{ $cancelUrl }}</small></li>
        </ul>
        <p><em>Ссылки действительны до: {{ $expiresAt }}</em></p>
    </div>
    @else
    <div class="info-box">
        <p>Это письмо является напоминанием о вашем подтвержденном приеме.</p>
    </div>
    @endif
    
    <p>Ждем вас в назначенное время!</p>
    
@endsection

@php
    $title = 'Напоминание о приеме на ' . ($appointmentDate ?? '');
    $header = 'Напоминание о приеме';
@endphp