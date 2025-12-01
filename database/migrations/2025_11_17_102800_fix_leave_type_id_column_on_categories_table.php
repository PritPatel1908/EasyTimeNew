<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('categories') || !Schema::hasColumn('categories', 'leave_type_id')) {
            return;
        }

        $driver = DB::getDriverName();

        if ($driver !== 'sqlsrv') {
            return;
        }

        $columnInfo = DB::selectOne("
            SELECT DATA_TYPE as data_type
            FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_NAME = 'categories' AND COLUMN_NAME = 'leave_type_id'
        ");

        if ($columnInfo && strtolower((string) $columnInfo->data_type) === 'nvarchar') {
            return;
        }

        try {
            Schema::table('categories', function (Blueprint $table) {
                $table->dropForeign(['leave_type_id']);
            });
        } catch (\Throwable $ignored) {
            // Foreign key already removed or did not exist.
        }

        DB::statement('ALTER TABLE categories ALTER COLUMN leave_type_id NVARCHAR(MAX) NULL');

        $categories = DB::table('categories')
            ->select('id', 'leave_type_id')
            ->whereNotNull('leave_type_id')
            ->get();

        foreach ($categories as $category) {
            $decoded = json_decode($category->leave_type_id ?? '', true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                continue;
            }

            $value = trim((string) $category->leave_type_id);
            if ($value === '') {
                DB::table('categories')->where('id', $category->id)->update([
                    'leave_type_id' => null,
                ]);
                continue;
            }

            DB::table('categories')->where('id', $category->id)->update([
                'leave_type_id' => json_encode([$value]),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('categories') || !Schema::hasColumn('categories', 'leave_type_id')) {
            return;
        }

        if (DB::getDriverName() !== 'sqlsrv') {
            return;
        }

        $categories = DB::table('categories')
            ->select('id', 'leave_type_id')
            ->whereNotNull('leave_type_id')
            ->get();

        foreach ($categories as $category) {
            $decoded = json_decode($category->leave_type_id ?? '', true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded) && count($decoded) > 0) {
                DB::table('categories')->where('id', $category->id)->update([
                    'leave_type_id' => (int) $decoded[0],
                ]);
            }
        }

        DB::statement('ALTER TABLE categories ALTER COLUMN leave_type_id BIGINT NULL');

        Schema::table('categories', function (Blueprint $table) {
            $table->foreign('leave_type_id')
                ->references('id')
                ->on('leave_types')
                ->nullOnDelete();
        });
    }
};
