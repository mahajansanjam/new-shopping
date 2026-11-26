<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('products')) {
            Schema::create('products', function (Blueprint $table) {
                $table->id();
                $table->string('name', 100);
                $table->string('category', 50);
                $table->decimal('price', 10, 2);
                $table->integer('stock_qty')->default(0);
                $table->string('status', 50)->default('In Stock');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('products');
    }
};
