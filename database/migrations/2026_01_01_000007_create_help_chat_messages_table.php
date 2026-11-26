<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('help_chat_messages')) {
            Schema::create('help_chat_messages', function (Blueprint $table) {
                $table->id();
                $table->integer('user_id')->nullable()->index();
                $table->string('user_name', 100)->nullable();
                $table->enum('sender', ['user', 'bot']);
                $table->text('message');
                $table->timestamp('created_at')->useCurrent()->index();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('help_chat_messages');
    }
};
