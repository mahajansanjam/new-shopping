<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('staff')) {
            Schema::create('staff', function (Blueprint $table) {
                $table->id();
                $table->string('staff_code', 50)->unique();
                $table->string('name', 100);
                $table->string('photo', 255)->nullable();
                $table->string('phone', 20)->index('idx_phone');
                $table->string('alternate_phone', 20)->nullable();
                $table->string('email', 100)->nullable();
                $table->string('role', 50)->default('Store Helper')->index('idx_role');
                $table->decimal('salary', 10, 2)->default(0.00);
                $table->date('joining_date')->nullable();
                $table->text('address')->nullable();
                $table->string('shift_timing', 100)->default('Full Day (8 AM - 8 PM)');
                $table->string('id_proof_number', 50)->nullable();
                $table->string('status', 20)->default('Active')->index('idx_status');
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('staff');
    }
};
