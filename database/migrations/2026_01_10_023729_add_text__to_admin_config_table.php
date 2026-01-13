<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admin_config', function (Blueprint $table) {
            $table->string('text')->after('type'); 
        });
    }

    public function down(): void
    {
        Schema::table('admin_config', function (Blueprint $table) {
            $table->dropColumn('text');
        });
    }
};
