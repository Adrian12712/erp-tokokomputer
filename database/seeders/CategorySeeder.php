<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['category_name' => 'Laptop & Notebook'],
            ['category_name' => 'Processor (CPU)'],
            ['category_name' => 'Motherboard'],
            ['category_name' => 'RAM (Memory)'],
            ['category_name' => 'Graphic Card (GPU)'],
            ['category_name' => 'Storage (SSD / HDD)'],
            ['category_name' => 'Power Supply (PSU)'],
            ['category_name' => 'Casing PC'],
            ['category_name' => 'Aksesoris & Peripheral'],
            ['category_name' => 'Jasa & Sparepart Servis'],
        ];

        foreach ($categories as $cat) {
            DB::table('categories')->updateOrInsert(['category_name' => $cat['category_name']], $cat);
        }
    }
}