<?php

namespace Database\Seeders;

use App\Models\AdminConfig;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UpdateAdminConfigSeeder extends Seeder
{
    public function run(): void
    {
        $data = AdminConfig::find(1);

        if ($data) {
            $data->type = 'admin_config';
            $data->password = Hash::make('admin123');
            $data->save();
        }
    }
}
