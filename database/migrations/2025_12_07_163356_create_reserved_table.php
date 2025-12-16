<?php

// database/migrations/2025_12_08_000001_create_reserved_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Create the reserved_table
        Schema::create('reserved_table', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')->constrained('reservations')->onDelete('cascade'); // link to the reservations table
            $table->string('first_name');
            $table->string('last_name');
            $table->string('specific_barber');
            $table->string('address');
            $table->date('date');
            $table->time('time');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reserved_table');
    }
};

