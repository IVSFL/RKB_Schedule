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
            $table->foreignId('department_id')->nullable()->constrained('departments')->cascadeOnDelete();
            $table->foreignId('office_id')->nullable()->constrained('offices')->cascadeOnDelete();
            $table->foreignId('type_id')->constrained('appointment_types')->cascadeOnDelete();

            // Статус заявки / визита
            $table->enum('status', [
              'pending', // Заявка ждет поддтверждения
              'confirmed', // Заявка подтверждена
              'rejected', // Заявка отклонена
              'complited', // Прием состоялся
              'missed', // Пациент не пришел 
            ])->default('pending');

            //Даты 
            $table->timestamp('requested_at')->useCurrent(); // Дата и время подачи заявки
            $table->timestamp('confirmed_at')->nullable(); // Дата и время, когда заявка была подтверждена (по умолчанию null)
            $table->date('appointment_date')->nullable();; // Дата приема
            $table->time('appointment_start_time')->nullable(); // Дата начала приема
            $table->time('appointment_end_time')->nullable(); // Дата окончания приема
            $table->timestamp('completed_at')->nullable(); // Когда состоялся прием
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
