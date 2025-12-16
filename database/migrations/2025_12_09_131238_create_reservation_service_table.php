<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reservation_service', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')
                  ->constrained('reservations')
                  ->cascadeOnDelete();
            $table->foreignId('service_id')
                  ->constrained('services')
                  ->cascadeOnDelete();
            $table->decimal('price_at_booking', 8, 2)->nullable(); // snapshot
            $table->timestamps();

            $table->unique(['reservation_id', 'service_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservation_service');
    }
};