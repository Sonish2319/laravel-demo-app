<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('username');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable();
            $table->boolean('is_password_set')->default(false);
            $table->boolean('is_password_changed')->default(false);
            $table->boolean('status')->default(true);
            $table->foreignId('role_id');
            $table->string('token')->nullable();
            $table->boolean('is_token_expired')->nullable();
            $table->integer('failed_attempts')->default(0);
            $table->timestamp('last_login_attempt')->nullable();
            $table->timestamp('last_failed_attempt')->nullable();
            $table->rememberToken();
            $table->timestamps();

            $table->index('username');
            $table->index('role_id');
            $table->index('status');
        });
    }

    public function down()
    {
        Schema::dropIfExists('users');
    }
};
