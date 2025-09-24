<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVisitsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_id')->constrained('appointments')->cascadeOnDelete();
            $table->date('visit_date');
            $table->time('visit_time');
            $table->enum('status', ['sheduled', 'completed', 'missed'])->default('sheduled');
            /**
             * Текущий статус заявки
             * - sheduled = заявка запланирована
             * - completed = заявка завершена (пациент пришел)
             * - missed = заявка пропущена (пациент не пришел)
             */
            $table->enum('confirm_method', ['doctor_mark', 'qr_scan'])->nullable();
            /**
             * Метод подтверждения
             * Если "doctor_mark" = врач подтвердил сам через систему
             * Если "qr_scan" = пациент сам подтвердился через QR-код
             */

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
        Schema::dropIfExists('visits');
    }
}
