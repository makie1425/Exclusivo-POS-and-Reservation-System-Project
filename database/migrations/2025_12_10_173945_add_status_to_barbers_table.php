<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('barbers', function (Blueprint $table) {
            // If status column does not exist yet, add it
            if (!Schema::hasColumn('barbers', 'status')) {
                $table->enum('status', ['present', 'absent', 'half_day', 'leave'])
                    ->default('present')
                    ->after('name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('barbers', function (Blueprint $table) {
            if (Schema::hasColumn('barbers', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};
