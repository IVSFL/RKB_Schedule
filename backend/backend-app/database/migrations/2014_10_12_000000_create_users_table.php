<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
          $table->id();
          $table->enum('role', ['patient', 'doctor', 'admin'])->default('patient');
          $table->string('first_name');
          $table->string('last_name');
          $table->string('middle_name');
          $table->date('birth_date');
          $table->string('phone')->unique();
          $table->string('email')->nullable()->unique();
          $table->string('telegram_id')->nullable()->unique();
          $table->string('password')->nullable();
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
        Schema::dropIfExists('users');
    }
}
