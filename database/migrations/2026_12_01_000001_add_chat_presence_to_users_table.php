<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'last_seen_at')) {
                $table->timestamp('last_seen_at')->nullable()->after('otp_expiry');
            }
            if (!Schema::hasColumn('users', 'typing_to_user_id')) {
                $table->unsignedBigInteger('typing_to_user_id')->nullable()->after('last_seen_at')->index();
            }
            if (!Schema::hasColumn('users', 'typing_at')) {
                $table->timestamp('typing_at')->nullable()->after('typing_to_user_id');
            }
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            foreach (['typing_at', 'typing_to_user_id', 'last_seen_at'] as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
