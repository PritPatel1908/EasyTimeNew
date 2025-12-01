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
        Schema::table('shift_rotations', function (Blueprint $table) {
            if (!Schema::hasColumn('shift_rotations', 'is_deleted')) {
                $table->boolean('is_deleted')->default(false)->after('shift_status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shift_rotations', function (Blueprint $table) {
            if (Schema::hasColumn('shift_rotations', 'is_deleted')) {
                $table->dropColumn('is_deleted');
            }
        });
    }
};
