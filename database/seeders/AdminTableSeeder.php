<?php

namespace Database\Seeders;

use App\Models\Admin\Admin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $records = [
            ['id' => 1, 'username' => 'ToeOoWaiYan', 'email' => 'toeoowaiyan4252@gmail.com', 'role' => 'root', 'password' => Hash::make('toeoowai4252')],
        ];

        Admin::insert($records);
    }
}
