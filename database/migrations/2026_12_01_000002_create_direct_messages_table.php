<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('direct_messages')) {
            Schema::create('direct_messages', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('sender_id')->index();
                $table->unsignedBigInteger('receiver_id')->index();
                $table->unsignedBigInteger('reply_to_id')->nullable()->index();
                $table->text('body')->nullable();
                $table->string('attachment_path')->nullable();
                $table->string('attachment_name')->nullable();
                $table->string('attachment_mime', 100)->nullable();
                $table->unsignedInteger('attachment_size')->nullable();
                $table->timestamp('delivered_at')->nullable();
                $table->timestamp('read_at')->nullable();
                $table->boolean('deleted_by_sender')->default(false);
                $table->boolean('deleted_by_receiver')->default(false);
                $table->boolean('deleted_for_everyone')->default(false);
                $table->timestamps();

                $table->index(['sender_id', 'receiver_id', 'id'], 'dm_pair_id_idx');
                $table->index(['receiver_id', 'read_at'], 'dm_receiver_read_idx');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('direct_messages');
    }
};
