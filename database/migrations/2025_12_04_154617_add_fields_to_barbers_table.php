<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('barbers', function (Blueprint $table) {
            // Only add if they don’t exist yet
            if (!Schema::hasColumn('barbers', 'status')) {
                $table->string('status')->default('available'); // available / inactive
            }
            if (!Schema::hasColumn('barbers', 'photo_path')) {
                $table->string('photo_path')->nullable();
            }
            if (!Schema::hasColumn('barbers', 'average_rating')) {
                $table->decimal('average_rating', 3, 1)->default(0); // 0.0 – 5.0
            }
        });
    }

    public function down(): void
    {
        Schema::table('barbers', function (Blueprint $table) {
            if (Schema::hasColumn('barbers', 'status')) {
                $table->dropColumn('status');
            }
            if (Schema::hasColumn('barbers', 'photo_path')) {
                $table->dropColumn('photo_path');
            }
            if (Schema::hasColumn('barbers', 'average_rating')) {
                $table->dropColumn('average_rating');
            }
        });
    }
};
