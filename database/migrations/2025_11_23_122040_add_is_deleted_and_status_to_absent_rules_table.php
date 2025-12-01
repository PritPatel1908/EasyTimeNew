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
        Schema::table('absent_rules', function (Blueprint $table) {
            if (!Schema::hasColumn('absent_rules', 'status')) {
                $table->integer('status')->default(1)->after('ignore_month_end_early');
            }
            if (!Schema::hasColumn('absent_rules', 'is_deleted')) {
                $table->boolean('is_deleted')->default(false)->after('status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('absent_rules', function (Blueprint $table) {
            if (Schema::hasColumn('absent_rules', 'is_deleted')) {
                $table->dropColumn('is_deleted');
            }
            if (Schema::hasColumn('absent_rules', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};
