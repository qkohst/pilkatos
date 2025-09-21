<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSettingGlobalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('setting_global', function (Blueprint $table) {
            $table->id();
            $table->string('nama_sekolah');
            $table->string('logo');
            $table->string('periode');
            $table->datetime('waktu_pemilihan_mulai');
            $table->datetime('waktu_pemilihan_selesai');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('setting_global');
    }
}
