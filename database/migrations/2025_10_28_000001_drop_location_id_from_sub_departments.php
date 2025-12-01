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
        if (Schema::hasTable('sub_departments') && Schema::hasColumn('sub_departments', 'location_id')) {
            Schema::table('sub_departments', function (Blueprint $table) {
                $table->dropColumn('location_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('sub_departments') && !Schema::hasColumn('sub_departments', 'location_id')) {
            Schema::table('sub_departments', function (Blueprint $table) {
                $table->json('location_id')->nullable()->after('email');
            });
        }
    }
};
