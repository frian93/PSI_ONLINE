<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Position;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'admin@gmail.com',
        //     // 'actual_pass' => '12333',
        //     'actual_pass' => Crypt::encrypt('12333'),
        //     'password' => Hash::make('12333'),

        // ]);

        User::factory()->createMany([
            [
                'name' => 'Test User',
                'email' => 'admin@gmail.com',
                'actual_pass' => Crypt::encrypt('12333'),
                'password' => Hash::make('12333'),
                'role' => ('1'),
                'status' => ('1'),
                'branch' => ('WH1'),
            ],
            [
                'name' => 'Jean',
                'email' => 'jean@gmail.com',
                'actual_pass' => Crypt::encrypt('12333'),
                'password' => Hash::make('12333'),
                'role' => ('3'),
                'status' => ('1'),
                'branch' => ('HMM'),

            ],
            [
                'name' => 'Management',
                'email' => 'management@gmail.com',
                'actual_pass' => Crypt::encrypt('12333'),
                'password' => Hash::make('12333'),
                'role' => ('2'),
                'status' => ('1'),
                'branch' => ('WH1'),

            ],

            [
                'name' => 'Warehouse man 1',
                'email' => 'warehouseman1@gmail.com',
                'actual_pass' => Crypt::encrypt('12333'),
                'password' => Hash::make('12333'),
                'role' => ('4'),
                'status' => ('1'),
            ],
            [
                'name' => 'Warehouse man 2',
                'email' => 'warehouseman2@gmail.com',
                'actual_pass' => Crypt::encrypt('12333'),
                'password' => Hash::make('12333'),
                'role' => ('4'),
                'status' => ('1'),
            ],
            [
                'name' => 'Warehouse man 3',
                'email' => 'warehouseman3@gmail.com',
                'actual_pass' => Crypt::encrypt('12333'),
                'password' => Hash::make('12333'),
                'role' => ('4'),
                'status' => ('1'),
            ],
            [
                'name' => 'Warehouse man 4',
                'email' => 'warehouseman4@gmail.com',
                'actual_pass' => Crypt::encrypt('12333'),
                'password' => Hash::make('12333'),
                'role' => ('4'),
                'status' => ('1'),
            ],
            [
                'name' => 'Warehouse man 5',
                'email' => 'warehouseman5@gmail.com',
                'actual_pass' => Crypt::encrypt('12333'),
                'password' => Hash::make('12333'),
                'role' => ('4'),
                'status' => ('1'),
            ],
            [
                'name' => 'Warehouse man 6',
                'email' => 'warehouseman6@gmail.com',
                'actual_pass' => Crypt::encrypt('12333'),
                'password' => Hash::make('12333'),
                'role' => ('4'),
                'status' => ('1'),
            ],

        ]);

        $this->call([
            BranchSeeder::class,
            PositionSeeder::class,
            RolesSeeder::class,
            ApproverLookupSeeder::class,

        ]);
    }
}
