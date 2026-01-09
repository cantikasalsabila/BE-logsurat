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
<<<<<<< HEAD:database/seeders/AdminConfigSeeder.php
=======
            'type' =>'delete',
>>>>>>> 8c467f84cf4b3b8dd11b43aaa892eb0e5427eedf:database/seeders/AddAdminConfigSeeder.php
            'password' => Hash::make('admin123'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
