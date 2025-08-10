<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Kurikulum extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('prodi', function (Blueprint $table) {
            $table->id('id');
            $table->string('kode_prodi')->unique();
            $table->string('nama_prodi')->nullable();
            $table->string('jenjang')->nullable();
            $table->string('akreditasi')->nullable();
            $table->string('kepala')->nullable();
        });

        Schema::create('kurikulum', function (Blueprint $table) {
            $table->id('id');
            $table->string('kode_kurikulum');
            $table->string('nama_kurikulum');
            $table->string('kode_prodi');
            $table->timestamps();
        });

        Schema::create('mata_kuliah', function (Blueprint $table) {
            $table->id('id');
            $table->string('kode_mk')->unique();
            $table->string('nama_mk');
            $table->tinyInteger('sks');
            $table->string('semester');
            $table->string('kode_prodi');
            $table->string('kode_kurikulum');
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
        Schema::dropIfExists('prodi');
        Schema::dropIfExists('kurikulum');
        Schema::dropIfExists('mata_kuliah');
    }
}
