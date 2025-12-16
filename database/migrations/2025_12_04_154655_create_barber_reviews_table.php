<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barber_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('barber_id')
                ->constrained('barbers')
                ->onDelete('cascade'); // delete reviews when barber is deleted
            $table->string('customer_name');
            $table->unsignedTinyInteger('rating'); // 1–5
            $table->text('comment')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barber_reviews');
    }
};
