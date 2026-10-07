<?php

namespace Database\Seeders;

use App\Models\Position;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        Position::insert([
            [
                'position_name' => 'Admin'
            ],
            [
                'position_name' => 'Management'
            ],
            [
                'position_name' => 'Accounting'
            ],
            [
                'position_name' => 'Treasury'
            ],
            [
                'position_name' => 'Credit and Collection'
            ],
            [
                'position_name' => 'Warehouse'
            ],
        ]);
    }
}
