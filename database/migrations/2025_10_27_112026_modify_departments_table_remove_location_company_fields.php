<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('departments', function (Blueprint $table) {
            // Remove location_id and company_id columns
            $table->dropColumn(['location_id', 'company_id']);

            // Add is_deleted boolean field
            $table->boolean('is_deleted')->default(false)->after('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('departments', function (Blueprint $table) {
            // Add back the columns
            $table->json('location_id')->nullable()->after('email');
            $table->json('company_id')->nullable()->after('location_id');

            // Remove is_deleted field
            $table->dropColumn('is_deleted');
        });
    }
};
