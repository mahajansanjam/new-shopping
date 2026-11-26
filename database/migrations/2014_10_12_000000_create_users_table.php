<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('name', 100);
                $table->string('email', 100)->unique();
                $table->string('phone', 20)->nullable();
                $table->string('password', 255);
                $table->string('role', 50)->default('admin');
                $table->string('provider', 50)->default('local');
                $table->timestamp('created_at')->useCurrent();
                $table->string('otp_code', 10)->nullable();
                $table->dateTime('otp_expiry')->nullable();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('users');
    }
};
