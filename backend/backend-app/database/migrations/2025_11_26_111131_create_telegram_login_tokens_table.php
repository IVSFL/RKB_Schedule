<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTelegramLoginTokensTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('telegram_login_tokens', function (Blueprint $table) {
      $table->id();
      $table->string('telegram_id')->index();
      $table->string('token')->unique();
      $table->timestamp('expires_at'); // время жизни токена 3 минуты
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
    Schema::dropIfExists('telegram_login_tokens');
  }
}
