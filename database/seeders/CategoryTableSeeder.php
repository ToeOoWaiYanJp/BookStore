<?php

namespace Database\Seeders;

use App\Models\Admin\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoryTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $records = [
            ['id' => 1, 'name' => 'IT'],
            ['id' => 2, 'name' => 'Horror'],
        ];
        Category::insert($records);
    }
}
