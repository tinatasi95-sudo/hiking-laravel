<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::create([
            'name'     => '系統管理員',
            'email'    => 'admin@hiking.com',
            'password' => bcrypt('tina0621'),
        ]);
    }
}
