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
        $dataEdit = AdminConfig::find(2);

        if ($data) {
            $data->type = 'edit';
            $data->password = Hash::make('edit321');
            $data->text ='edit321';
            $data->save();
        }
    
    }
}
