<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('orders')) {
            Schema::create('orders', function (Blueprint $table) {
                $table->id();
                $table->string('order_no', 50)->unique();
                $table->string('customer_name', 100);
                $table->integer('items_count')->default(1);
                $table->decimal('total_amount', 10, 2);
                $table->string('payment_method', 50)->default('UPI / Cash');
                $table->string('order_status', 50)->default('Completed');
                $table->timestamp('created_at')->useCurrent();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('orders');
    }
};
