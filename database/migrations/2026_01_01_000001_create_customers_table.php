<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('customers')) {
            Schema::create('customers', function (Blueprint $table) {
                $table->id();
                $table->string('customer_code', 20)->nullable()->unique();
                $table->string('name', 100);
                $table->string('phone', 20);
                $table->string('alternate_phone', 20)->nullable();
                $table->string('email', 100)->nullable();
                $table->text('address')->nullable();
                $table->string('landmark', 150)->nullable();
                $table->string('city', 50)->default('Local');
                $table->string('pincode', 10)->nullable();
                $table->string('khata_type', 50)->default('Regular Monthly');
                $table->decimal('credit_limit', 10, 2)->default(5000.00);
                $table->decimal('opening_balance', 10, 2)->default(0.00);
                $table->decimal('current_balance', 10, 2)->default(0.00);
                $table->text('ration_preferences')->nullable();
                $table->string('delivery_day', 50)->default('Anytime');
                $table->string('customer_tag', 50)->default('Regular Customer');
                $table->string('status', 20)->default('Active');
                $table->text('notes')->nullable();
                $table->timestamp('created_at')->useCurrent();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('customers');
    }
};
