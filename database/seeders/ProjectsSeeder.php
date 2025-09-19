<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProjectsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('projects')->insert([
            [   'id' => 1,
                'project_code' => 'PRJ001',
                'name' => 'Skyline Tower Construction',
                'status' => 'active',
                'start_date' => '2024-01-15',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'project_code' => 'PRJ002',
                'name' => 'Riverside Mall Development',
                'status' => 'planned',
                'start_date' => '2024-06-01',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [   'id' => 3,
                'project_code' => 'PRJ003',
                'name' => 'Greenfield Residential Area',
                'status' => 'on_hold',
                'start_date' => '2023-11-20',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
        //
    }
}
