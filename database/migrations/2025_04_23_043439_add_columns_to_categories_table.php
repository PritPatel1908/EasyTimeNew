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
        Schema::table('categories', function (Blueprint $table) {
            $table->time('skip_overtime')->nullable();
            $table->boolean('need_approval_for_overtime')->default(false)->after('skip_overtime');
            $table->boolean('regular_ot_on_wo')->default(false)->after('need_approval_for_overtime');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['regular_ot_on_wo', 'need_approval_for_overtime', 'skip_overtime']);
        });
    }
};
