<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('email');
            $table->string('member_id')->nullable()->after('id');
            $table->string('membership_type')->default('GOLD 6 BULAN')->after('password');
            $table->integer('total_sessions')->default(0)->after('membership_type');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'member_id', 'membership_type', 'total_sessions']);
        });
    }
};