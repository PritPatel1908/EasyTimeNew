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
        if (!Schema::hasTable('categories')) {
            return;
        }

        Schema::table('categories', function (Blueprint $table) {
            $booleanColumns = [
                'is_week_off_paid',
                'is_holiday_paid',
                'single_punch_allowed_present',
                'single_punch_allowed_half_day',
                'need_approval_for_overtime',
                'regular_ot_on_wo',
                'is_eligible_for_c_off',
                'allow_halfday_c_off',
                'allow_backdated_leave',
            ];

            foreach ($booleanColumns as $column) {
                if (!Schema::hasColumn('categories', $column)) {
                    $table->boolean($column)->default(false);
                }
            }

            $integerColumns = [
                'max_short_leave_minutes_per_month',
                'max_short_leave_minutes_per_application',
                'max_occurance_of_short_leave_in_month',
                'advance_short_leave_application',
                'backdated_day_limit',
                'advance_day_limit',
                'c_off_lapse_in_days',
                'maximum_accumulation',
                'maximum_request_in_a_month',
                'maximum_request_in_a_year',
            ];

            foreach ($integerColumns as $column) {
                if (!Schema::hasColumn('categories', $column)) {
                    $table->integer($column)->nullable();
                }
            }

            if (!Schema::hasColumn('categories', 'skip_overtime')) {
                $table->time('skip_overtime')->nullable();
            }

            if (!Schema::hasColumn('categories', 'leave_type_id')) {
                $table->json('leave_type_id')->nullable();
            }

            $decimalColumns = [
                'min_avail',
                'max_avail',
            ];

            foreach ($decimalColumns as $column) {
                if (!Schema::hasColumn('categories', $column)) {
                    $table->decimal($column, 10, 2)->nullable();
                }
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('categories')) {
            return;
        }

        Schema::table('categories', function (Blueprint $table) {
            $columns = [
                'is_week_off_paid',
                'is_holiday_paid',
                'single_punch_allowed_present',
                'single_punch_allowed_half_day',
                'need_approval_for_overtime',
                'regular_ot_on_wo',
                'is_eligible_for_c_off',
                'allow_halfday_c_off',
                'allow_backdated_leave',
                'max_short_leave_minutes_per_month',
                'max_short_leave_minutes_per_application',
                'max_occurance_of_short_leave_in_month',
                'advance_short_leave_application',
                'backdated_day_limit',
                'advance_day_limit',
                'c_off_lapse_in_days',
                'maximum_accumulation',
                'maximum_request_in_a_month',
                'maximum_request_in_a_year',
                'skip_overtime',
                'leave_type_id',
                'min_avail',
                'max_avail',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('categories', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
