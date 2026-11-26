<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('leads')) {
            Schema::create('leads', function (Blueprint $table) {
                $table->id();
                $table->string('customer_name', 100);
                $table->string('phone', 20);
                $table->string('email', 100)->nullable();
                $table->string('product_interest', 100)->nullable();
                $table->decimal('expected_amount', 10, 2)->default(0.00);
                $table->string('status', 50)->default('New');
                $table->timestamp('created_at')->useCurrent();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('leads');
    }
};
