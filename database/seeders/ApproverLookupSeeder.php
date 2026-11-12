<?php

namespace Database\Seeders;

use App\Models\ApproverLookup;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ApproverLookupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $approvers = [
            [
                'requestor_id' => '1',
                'approver_id' => '3',
                'approver_sequence' => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ];
        ApproverLookup::insert($approvers);
    }
}
