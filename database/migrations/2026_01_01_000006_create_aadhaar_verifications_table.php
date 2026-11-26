<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('aadhaar_verifications')) {
            Schema::create('aadhaar_verifications', function (Blueprint $table) {
                $table->id();
                $table->string('verification_code', 50)->unique();
                $table->string('aadhaar_number', 20);
                $table->string('masked_aadhaar', 20);
                $table->string('person_name', 150)->nullable();
                $table->string('dob', 30)->nullable();
                $table->string('gender', 20)->nullable();
                $table->text('address')->nullable();
                $table->string('status', 30)->default('VERIFIED');
                $table->integer('confidence_score')->default(95);
                $table->boolean('verhoeff_valid')->default(true);
                $table->string('verification_mode', 50)->default('LIVE_CAMERA');
                $table->longText('card_photo')->nullable();
                $table->timestamp('created_at')->useCurrent();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('aadhaar_verifications');
    }
};
