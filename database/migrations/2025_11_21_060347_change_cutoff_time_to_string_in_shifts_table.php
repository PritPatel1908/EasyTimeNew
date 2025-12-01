<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $driver = DB::getDriverName();
        
        if ($driver === 'sqlsrv') {
            // For SQL Server, first convert existing TIME values to string format (HH:MM)
            DB::statement("UPDATE [shifts] SET [cutoff_time] = CONVERT(VARCHAR(5), [cutoff_time], 108) WHERE [cutoff_time] IS NOT NULL");
            // Then change column type to VARCHAR
            DB::statement("ALTER TABLE [shifts] ALTER COLUMN [cutoff_time] VARCHAR(20) NULL");
        } else {
            // For MySQL, PostgreSQL, etc.
            Schema::table('shifts', function (Blueprint $table) {
                $table->string('cutoff_time', 20)->nullable()->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $driver = DB::getDriverName();
        
        if ($driver === 'sqlsrv') {
            // For SQL Server, convert back to TIME (but this might fail if extended values exist)
            // First, we need to clean any extended values
            DB::statement("UPDATE [shifts] SET [cutoff_time] = NULL WHERE [cutoff_time] IS NOT NULL AND CAST([cutoff_time] AS TIME) IS NULL");
            DB::statement("ALTER TABLE [shifts] ALTER COLUMN [cutoff_time] TIME NULL");
        } else {
            Schema::table('shifts', function (Blueprint $table) {
                $table->time('cutoff_time')->nullable()->change();
            });
        }
    }
};
