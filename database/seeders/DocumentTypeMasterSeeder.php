<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DocumentTypeMaster;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DocumentTypeMasterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DocumentTypeMaster::create([
            'type' => 'Pan Card'
        ]);

        DocumentTypeMaster::create([
            'type' => 'Address Proof'
        ]);

        DocumentTypeMaster::create([
            'type' => 'Educational Certificates'
        ]);

        DocumentTypeMaster::create([
            'type' => 'Id Proof'
        ]);

        DocumentTypeMaster::create([
            'type' => 'Passport'
        ]);

        DocumentTypeMaster::create([
            'type' => 'Aadhar Card'
        ]);

        DocumentTypeMaster::create([
            'type' => 'Driving Licence'
        ]);

        DocumentTypeMaster::create([
            'type' => 'Experience Certificates'
        ]);

        DocumentTypeMaster::create([
            'type' => 'Passport Size Photo'
        ]);

        DocumentTypeMaster::create([
            'type' => 'Educational Qualification'
        ]);

        DocumentTypeMaster::create([
            'type' => 'Experience Letter'
        ]);

        DocumentTypeMaster::create([
            'type' => 'Graduation Final Degree Certificate'
        ]);

        DocumentTypeMaster::create([
            'type' => 'Post-Graduation Final Degree Certificate'
        ]);

        DocumentTypeMaster::create([
            'type' => 'Medical Certificates'
        ]);

        DocumentTypeMaster::create([
            'type' => 'Non-Disclosure Agreement'
        ]);

        DocumentTypeMaster::create([
            'type' => 'Offer Letter'
        ]);

        DocumentTypeMaster::create([
            'type' => '10th Standard Certificate'
        ]);

        DocumentTypeMaster::create([
            'type' => '12th Standard Certificate'
        ]);

        DocumentTypeMaster::create([
            'type' => 'Academic Qualification Certificates'
        ]);

        DocumentTypeMaster::create([
            'type' => 'Bank Account Details'
        ]);

        DocumentTypeMaster::create([
            'type' => 'Bank Salary Account Details'
        ]);

        DocumentTypeMaster::create([
            'type' => 'Other Documents'
        ]);
    }
}
