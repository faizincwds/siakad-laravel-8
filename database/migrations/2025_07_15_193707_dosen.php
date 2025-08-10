<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Dosen extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dosen', function (Blueprint $table) {
            $table->uuid('id_dosen')->primary();
            $table->string('nama_dosen', 100);
            $table->string('tempat_lahir', 32);
            $table->date('tanggal_lahir');
            $table->char('jenis_kelamin', 1);
            $table->string('nidn', 10)->nullable();
            $table->string('nama_ibu_kandung', 100);
            $table->char('nik', 16)->nullable();
            $table->char('nip', 18)->nullable();
            $table->string('npwp', 15)->nullable();

            $table->smallInteger('kode_agama')->nullable();
            $table->smallInteger('kode_status_aktif')->nullable();
            $table->smallInteger('kode_jenis_sdm')->nullable();
            $table->string('no_sk_cpns', 80)->nullable();
            $table->date('tanggal_sk_cpns')->nullable();
            $table->string('no_sk_pengangkatan', 80)->nullable();
            $table->date('mulai_sk_pengangkatan')->nullable();
            $table->smallInteger('kode_lembaga_pengangkatan')->nullable();
            $table->smallInteger('kode_pangkat_golongan')->nullable();
            $table->smallInteger('kode_sumber_gaji')->nullable();

            $table->string('jalan', 80)->nullable();
            $table->string('dusun', 60)->nullable();
            $table->tinyInteger('rt')->nullable();
            $table->tinyInteger('rw')->nullable();
            $table->string('ds_kel', 60)->nullable();
            $table->char('kode_pos', 5)->nullable();
            $table->char('kode_wilayah', 8)->nullable();

            $table->string('telepon', 20)->nullable();
            $table->string('handphone', 20)->nullable();
            $table->string('email', 60)->nullable();

            $table->boolean('status_pernikahan');
            $table->string('nama_suami_istri', 100)->nullable();
            $table->char('nip_suami_istri', 18)->nullable();
            $table->date('tanggal_mulai_pns')->nullable();
            $table->smallInteger('kode_pekerjaan_suami_istri')->nullable();

            $table->boolean('mampu_handle_kebutuhan_khusus')->default(0);
            $table->boolean('mampu_handle_braille')->default(0);
            $table->boolean('mampu_handle_bahasa_isyarat')->default(0);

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
        Schema::dropIfExists('dosen');
    }
}
