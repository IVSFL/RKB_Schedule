<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAppointmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained('doctors')->cascadeOnDelete();
            $table->enum('status', ['pending', 'confirmed', 'rejected']);
            /**
             * Текущий статус заявки
             * - pending = заявка отправлена пациентом, но не подтверждена
             * - confirmed = заявка подтверждена
             * - rejected = заявка отклонена
             */
            $table->timestamp('requested_at')->useCurrent(); // Дата и время подачи заявки
            $table->timestamp('confirmed_at')->nullable(); // Дата и время, когда заявка была подтверждена (по умолчанию null)
            $table->timestamp('appointment_date')->nullable();; // Дата и время приема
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
        Schema::dropIfExists('appointments');
    }
}
