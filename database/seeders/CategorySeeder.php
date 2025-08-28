<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories=[
            ['category_name' => "Makanan", 'desc' => "Kategori Makanan"],
            ['category_name' => "Minuman", 'desc' => "Kategori Minuman"],
            ['category_name' => "Snack", 'desc' => "Kategori Snack"],
        ];

        DB::table('categories')->insert($categories);
    }
}