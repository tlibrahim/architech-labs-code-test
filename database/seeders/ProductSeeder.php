<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Seed canonical sample products used by the offers logic
        DB::table('products')->upsert([
            ['code' => 'R01', 'name' => 'Red Widget', 'price_cents' => 3295, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'G01', 'name' => 'Green Widget', 'price_cents' => 2495, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'B01', 'name' => 'Blue Widget', 'price_cents' => 795,  'created_at' => now(), 'updated_at' => now()],
        ], ['code'], ['name', 'price_cents', 'updated_at']);
    }
}
