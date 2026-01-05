<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminConfigSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('admin_config')->insert([
            'password' => Hash::make('admin123'), // Password default: admin123
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}