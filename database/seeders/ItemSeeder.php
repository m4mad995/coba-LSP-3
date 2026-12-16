<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Item::insert([
            ['name' => 'Bakso', 'category_id' => 1, 'price' => 15000, 'stock' => 10, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Es Jeruk', 'category_id' => 2, 'price' => 5000, 'stock' => 10, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
