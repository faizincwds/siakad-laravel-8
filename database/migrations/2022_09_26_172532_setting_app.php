<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class SettingApp extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('setting_app', function (Blueprint $table) {
            $table->id('id');
            $table->string('fav_app')->nullable();
            $table->string('logo_app')->nullable();
            $table->string('logo_web')->nullable();
            $table->string('nama_app')->nullable();
            $table->string('meta_app')->nullable();
            $table->string('keyword_app')->nullable();
            $table->string('email_app')->nullable();
            $table->string('telp')->nullable();
            $table->string('jam')->nullable();
            $table->text('alamat')->nullable();
            $table->text('maps')->nullable();
            $table->string('copyright')->nullable();
            $table->enum('notifikasi', ['on', 'off'])->default('off');
            $table->string('driver')->nullable();
            $table->string('host')->nullable();
            $table->string('ssl_tls')->nullable();
            $table->string('port')->nullable();
            $table->string('username')->nullable();
            $table->string('pass')->nullable();
            $table->string('from')->nullable();
        });

        Schema::create('lembaga', function (Blueprint $table) {
            $table->string('kd_lembaga')->primary();
            $table->string('logo')->nullable();
            $table->string('nama_lembaga')->nullable();
            $table->string('telepon')->nullable();
            $table->string('faximile')->nullable();
            $table->string('email')->nullable();
            $table->string('website')->nullable();
            $table->string('jalan')->nullable();
            $table->string('dusun')->nullable();
            $table->string('rt_rw')->nullable();
            $table->string('kelurahan')->nullable();
            $table->string('kota')->nullable();
            $table->text('kode_pos')->nullable();
        });



        Schema::create('periode', function (Blueprint $table) {
            $table->id('id');
            $table->string('kode_periode')->unique();
            $table->string('nama_periode')->nullable();
            $table->string('keterangan')->nullable();
            $table->string('status')->nullable();
        });

        Schema::create('skala_nilai', function (Blueprint $table) {
            $table->id('id');
            $table->string('nilai_min');
            $table->string('nilai_max');
            $table->string('nilai_huruf');
            $table->string('nilai_bobot');
            $table->string('predikat')->nullable();
        });

        // Schema::create('biodata_mahasiswa', function (Blueprint $table) {
        //     $table->id('id_mhs');
        //     $table->string('nim');
        //     $table->string('nisn')->nullable();
        //     $table->string('nama_mahasiswa');
        //     $table->string('jenis_kelamin');
        //     $table->string('tempat_lahir');
        //     $table->string('tanggal_lahir');
        //     $table->string('nohp')->nullable();
        //     $table->string('penerima_kps')->nullable();
        //     $table->string('nomor_kps')->nullable();
        //     $table->string('jalan')->nullable();
        //     $table->string('dusun')->nullable();
        //     $table->string('rt')->nullable();
        //     $table->string('rw')->nullable();
        //     $table->string('kelurahan')->nullable();
        //     $table->string('kode_pos')->nullable();
        //     $table->string('id_agama')->nullable();
        //     $table->string('id_negara')->nullable();
        //     $table->string('id_wilayah')->nullable();
        //     $table->string('id_jenis_tinggal')->nullable();
        //     $table->string('id_alat_transportasi')->nullable();
        //     $table->string('nik_ayah')->nullable();
        //     $table->string('nama_ayah');
        //     $table->string('tanggal_lahir_ayah')->nullable();
        //     $table->string('id_pendidikan_ayah')->nullable();
        //     $table->string('id_pekerjaan_ayah')->nullable();
        //     $table->string('id_penghasilan_ayah')->nullable();
        //     $table->string('nik_ibu')->nullable();
        //     $table->string('nama_ibu');
        //     $table->string('tanggal_lahir_ibu')->nullable();
        //     $table->string('id_pendidikan_ibu')->nullable();
        //     $table->string('id_pekerjaan_ibu')->nullable();
        //     $table->string('id_penghasilan_ibu')->nullable();
        //     $table->string('nama_wali')->nullable();
        //     $table->string('tanggal_lahir_wali')->nullable();
        //     $table->string('id_pendidikan_wali')->nullable();
        //     $table->string('id_pekerjaan_wali')->nullable();
        //     $table->string('id_penghasilan_wali')->nullable();
        //     $table->string('kd_prodi')->nullable();
        //     $table->string('periode_masuk')->nullable();
        //     $table->string('periode_keluar')->nullable();
        //     $table->string('status_mahasiswa')->nullable();
        //     $table->timestamps();
        // });





        // Schema::create('pembayaran', function (Blueprint $table) {
        //     $table->id('id_bayar');
        //     $table->string('kd_bayar');
        //     $table->string('nim');
        //     $table->string('kd_prodi');
        //     $table->string('kd_smt');
        //     $table->string('keterangan');
        //     $table->string('status_bayar');
        //     $table->timestamps();
        // });

        // Schema::create('krs_khs', function (Blueprint $table) {
        //     $table->id('id_krs');
        //     $table->string('nim');
        //     $table->string('jenis_krs');
        //     $table->string('kd_prodi');
        //     $table->string('kd_smt');
        //     $table->string('kd_mk');
        //     $table->string('nilai_huruf')->nullable();
        //     $table->string('nilai_angka')->nullable();
        //     $table->string('nilai_skala')->nullable();
        //     $table->string('keterangan')->nullable();
        //     $table->string('status_krs');
        //     $table->timestamps();
        // });

        // Schema::create('transkrip', function (Blueprint $table) {
        //     $table->id('id_transkrip');
        //     $table->string('nim');
        //     $table->string('total_sks');
        //     $table->string('ips');
        //     $table->string('ipk');
        //     $table->timestamps();
        // });




        // //REFERENSI



        // Schema::create('kelas_kuliah', function (Blueprint $table) {
        //     $table->id('id_kelas');
        //     $table->string('nama_kelas');
        //     $table->string('nim');
        //     $table->string('kd_dosen');
        //     $table->string('kd_prodi');
        //     $table->string('status_smt');
        //     $table->timestamps();
        // });

        // Schema::create('dosen_walas', function (Blueprint $table) {
        //     $table->id('id_walas');
        //     $table->string('nim');
        //     $table->string('kd_dosen');
        //     $table->string('kd_prodi');
        //     $table->string('kd_periode');
        //     $table->string('status');
        //     $table->timestamps();
        // });

        // Schema::create('jadwal_kuliah', function (Blueprint $table) {
        //     $table->id('id_jk');
        //     $table->string('id_kelas');
        //     $table->string('kd_dosen');
        //     $table->string('kd_mk');
        //     $table->string('kd_prodi');
        //     $table->string('nama_ruangan');
        //     $table->string('hari');
        //     $table->string('pukul');
        //     $table->string('keterangan');
        //     $table->string('status_jadwal');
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

        Schema::dropIfExists('setting_app');
        Schema::dropIfExists('lembaga');
        Schema::dropIfExists('periode');
        Schema::dropIfExists('skala_nilai');
    }
}
