<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AddAdminConfigSeeder extends Seeder
{
    public function run(): void
    {
        
        DB::table('admin_config')->insert([
            'password' => Hash::make('delete123'),
            'type' => 'delete',
            'text' => 'delete123',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

      
        DB::table('admin_config')->insert([
            'password' => Hash::make('edit123'),
            'type' => 'edit',
            'text' => 'edit123',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('admin_config') ->insert([
            'password' =>Hash::make('admin123'),
            'type' => 'admin',
            'text' => 'admin123',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}