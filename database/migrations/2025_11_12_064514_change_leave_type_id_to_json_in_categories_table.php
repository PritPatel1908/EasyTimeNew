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
        Schema::table('categories', function (Blueprint $table) {
            // Drop foreign key constraint
            $table->dropForeign(['leave_type_id']);
            // Drop the existing column
            $table->dropColumn('leave_type_id');
        });

        Schema::table('categories', function (Blueprint $table) {
            // Add JSON column for multiple leave type IDs
            $table->json('leave_type_id')->nullable()->after('maximum_request_in_a_year');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            // Drop JSON column
            $table->dropColumn('leave_type_id');
        });

        Schema::table('categories', function (Blueprint $table) {
            // Restore foreignId column
            $table->foreignId('leave_type_id')->nullable()->constrained('leave_types')->after('maximum_request_in_a_year');
        });
    }
};
