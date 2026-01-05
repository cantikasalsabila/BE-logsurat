<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('jenissurat', function (Blueprint $table) {
            $table->id('id_jenissurat');
            $table->string('nama');
            $table->string('kode', 10)->unique();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('jenissurat');
    }
};