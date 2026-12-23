<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('api_token_hash', 64)->nullable()->unique();
        });

        Schema::table('bookings', function (Blueprint $table) {
            // Holds seat_id only while the booking is active, so the database
            // itself refuses two active bookings for one seat.
            $table->unsignedBigInteger('active_seat_id')->nullable()
                ->virtualAs("case when status in ('pending','confirmed') then seat_id end");
            $table->unique('active_seat_id');
            $table->index(['status', 'expires_at']);
        });

        Schema::table('events', function (Blueprint $table) {
            $table->index(['status', 'starts_at']);
        });
    }

    public function down(): void
    {
        Schema::table('events', fn (Blueprint $t) => $t->dropIndex(['status', 'starts_at']));
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropIndex(['status', 'expires_at']);
            $table->dropUnique(['active_seat_id']);
            $table->dropColumn('active_seat_id');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['api_token_hash']);
            $table->dropColumn('api_token_hash');
        });
    }
};
