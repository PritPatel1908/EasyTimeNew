<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('units', function (Blueprint $table) {
            // Drop latitude and longitude columns if they exist
            if (Schema::hasColumn('units', 'latitude')) {
                $table->dropColumn('latitude');
            }
            if (Schema::hasColumn('units', 'longitude')) {
                $table->dropColumn('longitude');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('units', function (Blueprint $table) {
            // Restore latitude and longitude columns
            $table->double('latitude')->nullable()->after('email');
            $table->double('longitude')->nullable()->after('latitude');
        });
    }
};
