<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SitesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('sites')->insert([
            [   'id' => 1,
                'site_code' => 'SITE001',
                'name' => 'Downtown Office Complex',
                'city' => 'New York',
                'country' => 'US',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'site_code' => 'SITE002',
                'name' => 'Lakeside Residential Area',
                'city' => 'Chicago',
                'country' => 'US',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [   'id' => 3,
                'site_code' => 'SITE003',
                'name' => 'Mountainview Shopping Center',
                'city' => 'Denver',
                'country' => 'US',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
        //
    }
}
