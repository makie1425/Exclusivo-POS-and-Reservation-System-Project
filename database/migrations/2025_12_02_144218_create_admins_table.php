<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admins', function (Blueprint $table) {
            $table->id();   // BIGINT UNSIGNED

            // Make sure this matches roles.id (BIGINT UNSIGNED)
            // If you always have a default "Admin" role with id = 1,
            // you can keep default(1). Otherwise, change/remove the default.
            $table->unsignedBigInteger('role_id')->default(1);

            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();

            $table->foreign('role_id')
                  ->references('id')
                  ->on('roles')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admins');
    }
};
