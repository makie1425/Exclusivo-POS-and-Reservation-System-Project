<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();                        // BIGINT UNSIGNED PRIMARY KEY
            $table->string('name')->unique();    // e.g. "Administrator"
            $table->string('slug')->unique();    // e.g. "admin"
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
