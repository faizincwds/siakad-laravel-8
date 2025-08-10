<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Mahasiswa extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('riwayat_mahasiswa', function (Blueprint $table) {
            $table->id('id');
            $table->string('kode_mahasiswa'); //relasi ke kode_mahasiswa
            $table->string('kode_dosen'); //relasi ke nidn dosen
            $table->string('kode_periode'); //relasi ke kd_periode periode
            $table->string('status'); //keterangan status Aktif/Non Aktif/Cuti/Mengundurkan Diri/Dikeluarkan/Lulus/Dropout
            $table->timestamps();
        });

        Schema::create('mahasiswa', function (Blueprint $table) {
            $table->uuid('id_mahasiswa')->primary()->comment('Primary Key, kosongkan ketika mode Tambah');
            $table->string('nama_mahasiswa', 100)->comment('Nama Mahasiswa');
            $table->char('jenis_kelamin', 1)->comment('L: Laki-laki, P: Perempuan, *: Belum ada informasi');
            $table->string('tempat_lahir', 32);
            $table->date('tanggal_lahir');
            $table->smallInteger('kode_agama')->comment('Web Service: GetAgama');
            $table->char('nik', 16)->comment('Nomor Induk Kependudukan, wajib di isi');
            $table->char('nisn', 10)->nullable()->comment('Nomor Induk Siswa Nasional');
            $table->char('npwp', 15)->nullable()->comment('Nomor Pokok Wajib Pajak');
            $table->char('kewarganegaraan', 2)->comment('Web Service: GetNegara');
            $table->string('jalan', 80)->nullable();
            $table->string('dusun', 60)->nullable();
            $table->unsignedTinyInteger('rt')->nullable();
            $table->unsignedTinyInteger('rw')->nullable();
            $table->string('kelurahan', 60);
            $table->unsignedSmallInteger('kode_pos')->nullable();
            $table->char('kode_wilayah', 8)->comment('ID Wilayah. Web Service: GetWilayah');
            $table->unsignedTinyInteger('kode_jenis_tinggal')->nullable()->comment('Web Service: GetJenisTinggal');
            $table->unsignedTinyInteger('kode_alat_transportasi')->nullable()->comment('Web Service: GetAlatTransportasi');
            $table->string('telepon', 20)->nullable();
            $table->string('handphone', 20)->nullable();
            $table->string('email', 60)->nullable();
            $table->boolean('penerima_kps')->comment('0: Bukan penerima KPS, 1: Penerima KPS');
            $table->string('nomor_kps', 80)->nullable()->comment('Nomor KPS (KARTU PERLINDUNGAN SOSIAL)');
            $table->char('nik_ayah', 16)->nullable()->comment('Nomor Induk Kependudukan, wajib di isi');
            $table->string('nama_ayah', 100)->nullable();
            $table->date('tanggal_lahir_ayah')->nullable();
            $table->unsignedTinyInteger('kode_pendidikan_ayah')->nullable()->comment('Web Service: GetJenjangPendidikan');
            $table->unsignedInteger('kode_pekerjaan_ayah')->nullable()->comment('Web Service: GetPekerjaan');
            $table->unsignedInteger('kode_penghasilan_ayah')->nullable()->comment('Web Service: GetPenghasilan');
            $table->char('nik_ibu', 16)->nullable()->comment('Nomor Induk Kependudukan, wajib di isi');
            $table->string('nama_ibu_kandung', 100);
            $table->date('tanggal_lahir_ibu')->nullable();
            $table->unsignedTinyInteger('kode_pendidikan_ibu')->nullable()->comment('Web Service: GetJenjangPendidikan');
            $table->unsignedInteger('kode_pekerjaan_ibu')->nullable()->comment('Web Service: GetPekerjaan');
            $table->unsignedInteger('kode_penghasilan_ibu')->nullable()->comment('Web Service: GetPenghasilan');
            $table->string('nama_wali', 100)->nullable();
            $table->date('tanggal_lahir_wali')->nullable();
            $table->unsignedTinyInteger('kode_pendidikan_wali')->nullable()->comment('Web Service: GetJenjangPendidikan');
            $table->unsignedInteger('kode_pekerjaan_wali')->nullable()->comment('Web Service: GetPekerjaan');
            $table->unsignedInteger('kode_penghasilan_wali')->nullable()->comment('Web Service: GetPenghasilan');
            $table->unsignedInteger('kode_kebutuhan_khusus_mahasiswa')->default(0)->comment('Default 0');
            $table->unsignedInteger('kode_kebutuhan_khusus_ayah')->default(0)->comment('Default 0');
            $table->unsignedInteger('kode_kebutuhan_khusus_ibu')->default(0)->comment('Default 0');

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
        Schema::dropIfExists('riwayat_mahasiswa');
        Schema::dropIfExists('mahasiswa');
    }
}
