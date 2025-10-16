<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run()
    {
        \App\Models\Supplier::factory(5)->create();      // Create 5 suppliers
        \App\Models\Product::factory(10)->create();      // Create 10 products
        \App\Models\StockLog::factory(20)->create();     // Create 20 stock logs
    }
}
