<?php

namespace Database\Seeders;

use App\Models\Admin\Author;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AuthorTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $records = [
            ['id'=>1, 'name' => 'Htet Naing', 'image' =>'something', 'description' => 'Become a web developer within one day.'],
        ];

        Author::insert($records);
    }
}
