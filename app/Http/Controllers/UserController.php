<?php
// app/Http/Controllers/UserController.php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class UserController extends Controller
{
    public function downloadCsv()
    {
        $data = [
            ['*code', '*name', 'card', 'fname', 'mname', 'lname', '*email', '*password', '*location_id', '*company_id', '*department_id', '*sub_department_id', '*dob', '*join date', '*data_policy_id', '*shift_rotation_id', '*leave_group_id', '*late_coming_rule_id', '*early_going_rule_id', '*half_day_rule_id'. '*absent_rule_id', '*overtime_rule_id', '*gender'],
        ];

        $file = fopen('export.csv', 'w');

        // Write the data to the CSV file
        foreach ($data as $row) {
            fputcsv($file, $row);
        }

        fclose($file);

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="export.csv"',
        ];

        return response()->download('export.csv', 'export.csv', $headers);
    }
}
