<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNotificationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('visit_id')->constrained('visits')->nullOnDelete();
            $table->enum('type', ['phone', 'sms', 'telegram', 'email'])->default('phone');
            /**
             * Тип уведомления
             * - phone = телефонный звонок, ставим по стандарту, тк пользователь может не указать telegram и email
             * - sms = СМС рассылка
             * - telegram = уведомление в Telegram боте
             * - email = письмо на электронную почту
             */
            $table->enum('status', ['pending', 'sent', 'delivered', 'failed'])->default('pending');
            /**
             * Статус уведомления
             * - pending = уведомления ожидает отправки уведомления
             * - sent = уведомление отправлено
             * - delivered - уведомление доставлено
             * - failed - стороняя ошибка (неверный номер телефона, неверная почта, неверный telegram_id)
             */
            $table->timestamp('scheduled_at'); // Дата и время на которое запланированно уведомления
            $table->timestamp('sent_at')->nullable(); // Дата и время отправки уведомления
            $table->text('content'); // текст уведомления
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('notifications');
    }
}
