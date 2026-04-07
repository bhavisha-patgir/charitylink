<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class DashboardSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $path = database_path('seeders/donor_dashboard_seed.sql');
        $sql = File::get($path);
        
        // Execute the SQL
        DB::unprepared($sql);
    }
}
