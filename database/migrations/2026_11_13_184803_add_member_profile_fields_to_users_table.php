<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->date('date_of_birth')->nullable()->after('phone');
            $table->string('training_focus')->nullable()->after('date_of_birth');
            $table->string('favorite_zone')->nullable()->after('training_focus');
            $table->date('membership_expires_at')->nullable()->after('membership_type');
            $table->string('role')->default('member')->change();
        });

        DB::table('users')
            ->where('role', 'user')
            ->update(['role' => 'member']);

        DB::table('users')
            ->whereNull('member_id')
            ->orderBy('id')
            ->eachById(function (object $user): void {
                DB::table('users')
                    ->where('id', $user->id)
                    ->update(['member_id' => 'GB-'.str_pad((string) $user->id, 6, '0', STR_PAD_LEFT)]);
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['date_of_birth', 'training_focus', 'favorite_zone', 'membership_expires_at']);
            $table->string('role')->default('user')->change();
        });
    }
};
