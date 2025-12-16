<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // IMPORTANT: if the table already exists, do nothing
        if (Schema::hasTable('reservations')) {
            return;
        }

        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('contact_number', 20);
            $table->string('address')->nullable();
            $table->foreignId('barber_id')->constrained('barbers');
            $table->date('date');
            $table->time('time');
            $table->string('status')->default('booked');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Only drop if it exists (for safety)
        if (Schema::hasTable('reservations')) {
            Schema::dropIfExists('reservations');
        }
    }
};
