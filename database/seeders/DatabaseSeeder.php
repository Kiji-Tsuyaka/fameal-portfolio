<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with portfolio-ready sample data.
     */
    public function run(): void
    {
        $this->call([
            MasterDataSeeder::class,
            DemoDataSeeder::class,
        ]);
    }
}
