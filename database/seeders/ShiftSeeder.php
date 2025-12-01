<?php

namespace Database\Seeders;

use App\Models\Shift;
use App\Models\ShiftRotation;
use Illuminate\Database\Seeder;
use App\Jobs\ProcessRotationMusters;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ShiftSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Shift::create([
            'name' => 'Shift 1',
            'code' => 'SF1',
            'location_id' => '1',
            'company_id' => '1',
            'in_time' => '09:30:00',
            'out_time' => '18:30:00',
            'first_half_end_time' => '13:59:59',
            'second_half_start_time' => '14:00:00',
            'auto_from' => '09:15:00',
            'auto_to' => '18:44:59',
            'set_cutoff' => true,
            'cutoff_time' => '22:00:00',
        ]);

        // Shift::create([
        //     'name' => 'Shift 2',
        //     'code' => 'SF2',
        //     'location_id' => '1',
        //     'company_id' => '2',
        //     'in_time' => '19:00:00',
        //     'out_time' => '04:00:00',
        //     'first_half_end_time' => '23:29:59',
        //     'second_half_start_time' => '23:30:00',
        //     'auto_from' => '18:45:00',
        //     'auto_to' => '04:15:00',
        //     'set_cutoff' => true,
        //     'cutoff_time' => '08:00:00',
        // ]);

        // Shift::create([
        //     'name' => 'Shift 3',
        //     'code' => 'SF3',
        //     'location_id' => '2',
        //     'company_id' => '2',
        //     'in_time' => '05:00:00',
        //     'out_time' => '09:00:00',
        //     'first_half_end_time' => '06:59:59',
        //     'second_half_start_time' => '07:00:00',
        //     'auto_from' => '04:45:00',
        //     'auto_to' => '09:10:00',
        //     'set_cutoff' => true,
        //     'cutoff_time' => '06:00:00',
        // ]);

        $rotational_shift = ShiftRotation::create([
            'code' => 'Shift Rotation 1',
            'start_date' => '2024-11-01',
            'skip_days_on_month_end' => true
        ]);

        $rotationValues = [
            [
                'shift_rotation_id' => 1,
                'shift_id' => 1,
                'days' => 31,
            ],
            // [
            //     'shift_rotation_id' => 1,
            //     'shift_id' => 2,
            //     'days' => 7,
            // ],
            // [
            //     'shift_rotation_id' => 1,
            //     'shift_id' => 3,
            //     'days' => 7,
            // ],
        ];

        foreach ($rotationValues as $value) {
            $rotational_shift->rotation_values()->create($value);
        }

        ProcessRotationMusters::dispatch($rotational_shift)->onQueue('processing');
    }
}
