<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Referensi extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ref_agama', function (Blueprint $table) {
            $table->id();
            $table->string('kode');
            $table->string('nama_agama');
            $table->timestamps();
        });
        Schema::create('ref_jenis_tinggal', function (Blueprint $table) {
            $table->id();
            $table->string('kode');
            $table->string('nama_jenis_tinggal');
            $table->timestamps();
        });
        Schema::create('ref_alat_transportasi', function (Blueprint $table) {
            $table->id();
            $table->string('kode');
            $table->string('nama_alat_transportasi');
            $table->timestamps();
        });
        Schema::create('ref_pendidikan', function (Blueprint $table) {
            $table->id();
            $table->string('kode');
            $table->string('nama_pendidikan');
            $table->timestamps();
        });
        Schema::create('ref_pekerjaan', function (Blueprint $table) {
            $table->id();
            $table->string('kode');
            $table->string('nama_pekerjaan');
            $table->timestamps();
        });
        Schema::create('ref_penghasilan', function (Blueprint $table) {
            $table->id();
            $table->string('kode');
            $table->string('nama_penghasilan');
            $table->timestamps();
        });
        Schema::create('ref_kebutuhan_khusus', function (Blueprint $table) {
            $table->id();
            $table->string('kode');
            $table->string('nama_kebutuhan_khusus');
            $table->timestamps();
        });

        // Schema::create('ref_wilayah', function (Blueprint $table) {
        //     $table->char('id', 13)->primary();  // id_wilayah
        //     $table->string('kode');
        //     $table->string('nama');
        //     $table->timestamps();
        // });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ref_agama');
        Schema::dropIfExists('ref_jenis_tinggal');
        Schema::dropIfExists('ref_alat_transportasi');
        Schema::dropIfExists('ref_pendidikan');
        Schema::dropIfExists('ref_pekerjaan');
        Schema::dropIfExists('ref_penghasilan');
        Schema::dropIfExists('ref_kebutuhan_khusus');
    }
}
