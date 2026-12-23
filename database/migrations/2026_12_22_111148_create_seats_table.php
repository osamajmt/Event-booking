<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seats', function (Blueprint $table) {

            $table->id();

            $table->foreignId('event_id')
                  ->constrained('events')
                  ->restrictOnDelete();

            $table->string('seat_number');

            $table->enum('status', [
                'available',
                'reserved',
                'booked'
            ])->default('available');

            $table->unique([
                'event_id',
                'seat_number'
            ]);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seats');
    }
};
