<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pos_order_items', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('pos_order_id');
            $table->unsignedBigInteger('service_id');

            // snapshot so price/name won’t change if you edit Services later
            $table->string('service_name');
            $table->decimal('price', 10, 2)->default(0);
            $table->unsignedInteger('duration_minutes')->nullable();

            $table->timestamps();

            $table->foreign('pos_order_id')
                ->references('id')->on('pos_orders')
                ->onDelete('cascade');

            $table->foreign('service_id')
                ->references('id')->on('services');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pos_order_items');
    }
};
    