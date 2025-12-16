<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pos_orders', function (Blueprint $table) {
            $table->id();

            // basic customer info
            $table->string('customer_name');
            $table->string('customer_phone')->nullable();

            // links
            $table->unsignedBigInteger('barber_id')->nullable();
            $table->unsignedBigInteger('reservation_id')->nullable();

            // walk-in or from reservation
            $table->enum('source_type', ['walkin', 'reservation'])->default('walkin');

            // waiting / in_progress / completed (before payment) / paid / cancelled
            $table->enum('status', [
                'waiting',
                'in_progress',
                'completed',
                'paid',
                'cancelled',
            ])->default('waiting');

            // money
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->decimal('tip', 10, 2)->default(0);
            $table->decimal('total', 10, 2)->default(0);

            // cash / gcash / card
            $table->string('payment_method')->nullable();
            $table->timestamp('paid_at')->nullable();

            $table->timestamps();

            // FKs (no cascade delete – keep history)
            $table->foreign('barber_id')->references('id')->on('barbers');
            $table->foreign('reservation_id')->references('id')->on('reservations');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pos_orders');
    }
};
