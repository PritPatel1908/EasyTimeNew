<?php

namespace Database\Seeders;

use App\Models\ApprovalFlow;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ApprovalFlowSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $approval_flow = ApprovalFlow::create([
            'approval_flow_code' => 'Default Approval Flow'
        ]);

        $approval_flow_detail = $approval_flow->approval_flow_details()->create([
            'level' => 1,
            'approval_flow_id' => $approval_flow->id
        ]);

        $approval_flow_detail->users()->sync([1]);
    }
}
