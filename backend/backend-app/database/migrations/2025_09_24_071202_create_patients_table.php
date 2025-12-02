<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePatientsTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('patients', function (Blueprint $table) {
      $table->id();
      $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
      $table->string('first_name');
      $table->string('last_name');
      $table->string('middle_name');
      $table->date('birth_date');
      $table->string('email')->nullable()->unique();
      $table->timestamp('email_verified_at')->nullable();
      $table->enum('notification_type', ['phone', 'sms', 'telegram', 'email'])->default('phone');
      $table->date('confirmed_at')->nullable();
      $table->string('confirmed_by')->nullable();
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
    Schema::dropIfExists('patients');
  }
}
