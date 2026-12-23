<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {

            $table->id();

            $table->foreignId('created_by')
                  ->constrained('users')
                  ->restrictOnDelete();

            $table->string('title');

            $table->text('description')->nullable();

            $table->string('location');

            $table->dateTime('starts_at');

            $table->dateTime('ends_at');

            $table->decimal('price', 10, 2);

            $table->enum('status', [
                'draft',
                'published',
                'cancelled'
            ])->default('draft');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
