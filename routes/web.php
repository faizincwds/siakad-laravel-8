<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/test', 'TestController@index');
Route::post('/test/import', 'TestController@import');


// =========================================================== DATA UTAMA ================================//
// Halaman Dashboard
Route::get('/app', 'AppController@index')->middleware(['auth','is_admin']);

// Halaman Pembayaran
Route::get('/app/bayar', 'BayarController@index')->middleware(['auth','is_admin']);


// Halaman Login
Route::get('/', 'LoginController@index')->name('login')->middleware('guest');
Route::post('/', 'LoginController@authenticate');
Route::get('/logout', 'LoginController@logout');

// Reset Password
Route::get('/lupa-password', 'LupaPasswordController@index');
Route::post('/reset/{id}', 'LupaPasswordController@update');
Route::get('/reset/{id}/generate', 'LupaPasswordController@generate');
Route::get('/token', 'LupaPasswordController@verify');
Route::post('/token', 'LupaPasswordController@verify');
Route::get('/resend', 'LupaPasswordController@resend');
Route::post('/sender', 'LupaPasswordController@sender');

// Registrasi
Route::get('/register', 'RegisterController@index')->middleware('guest');
Route::post('/register', 'RegisterController@create');


// =========================================================== END DATA UTAMA ================================//

// Halaman Pembayaran
Route::get('/app/bayar', 'BayarController@index')->middleware(['auth', 'is_admin']);

// Halaman Mahasiswa
Route::get('/app/mahasiswa', 'MahasiswaController@index')->middleware(['auth', 'is_admin']);
Route::post('/app/mahasiswa', 'MahasiswaController@create')->middleware(['auth', 'is_admin']);
Route::get('/app/mahasiswa/{id}/detail', 'MahasiswaController@detail')->middleware(['auth', 'is_admin']);
Route::get('/mahasiswa/{id}/edit', 'MahasiswaController@edit')->middleware(['auth', 'is_admin']);
Route::post('/mahasiswa/{id}/update', 'MahasiswaController@update')->middleware(['auth', 'is_admin']);
Route::get('/mahasiswa/{id}/del', 'MahasiswaController@delete')->middleware(['auth', 'is_admin']);
Route::post('/mahasiswa/import', 'MahasiswaController@import')->middleware(['auth', 'is_admin']);
Route::get('/json/mahasiswa', 'MahasiswaController@json')->middleware(['auth', 'is_admin']);

// =========================================================== END PERKULIAHAN ================================//


// Halaman KRS
Route::get('/app/krs', 'KrsController@index')->middleware(['auth', 'is_admin']);

// Halaman Kelas Perkuliahan
Route::get('/app/kelas', 'KelasController@index')->middleware(['auth', 'is_admin']);

// Halaman Nilai Perkuliahan
Route::get('/app/nilai', 'NilaiController@index')->middleware(['auth', 'is_admin']);

// Halaman Jadwal Perkuliahan
Route::get('/app/jadwal', 'JadwalController@index')->middleware(['auth', 'is_admin']);




// =========================================================== MASTER DATA ================================//

// Halaman Profil PT
Route::get('/app/lembaga', 'LembagaController@index')->middleware(['auth', 'is_admin']);
Route::post('/app/lembaga', 'LembagaController@create')->middleware(['auth', 'is_admin']);
Route::post('/lembaga/{id}/update', 'LembagaController@update')->middleware(['auth', 'is_admin']);

// Halaman Dosen
Route::get('/app/dosen', 'DosenController@index')->middleware(['auth', 'is_admin']);
Route::post('/app/dosen', 'DosenController@create')->middleware(['auth', 'is_admin']);
Route::get('/dosen/{id}/edit', 'DosenController@edit')->middleware(['auth', 'is_admin']);
Route::post('/dosen/{id}/update', 'DosenController@update')->middleware(['auth', 'is_admin']);
Route::get('/dosen/{id}/del', 'DosenController@delete')->middleware(['auth', 'is_admin']);
Route::post('/dosen/import', 'DosenController@import')->middleware(['auth', 'is_admin']);
Route::get('/dosen/export', 'DosenController@export')->middleware(['auth', 'is_admin']);
Route::get('/dosen/export/pdf', 'DosenController@export_pdf')->middleware(['auth', 'is_admin']);
Route::get('/json/dosen', 'DosenController@json')->middleware(['auth', 'is_admin']);

// Halaman Program Studi
Route::get('/app/prodi', 'ProdiController@index')->middleware(['auth', 'is_admin']);
Route::post('/app/prodi', 'ProdiController@create')->middleware(['auth', 'is_admin']);
Route::get('/prodi/{id}/edit', 'ProdiController@edit')->middleware(['auth', 'is_admin']);
Route::post('/prodi/{id}/update', 'ProdiController@update')->middleware(['auth', 'is_admin']);
Route::get('/prodi/{id}/del', 'ProdiController@delete')->middleware(['auth', 'is_admin']);
Route::get('/json/prodi', 'ProdiController@json')->middleware(['auth', 'is_admin']);

// Halaman Skala
Route::get('/app/skala', 'SkalaController@index')->middleware(['auth', 'is_admin']);
Route::post('/app/skala', 'SkalaController@create')->middleware(['auth', 'is_admin']);
Route::get('/skala/{id}/edit', 'SkalaController@edit')->middleware(['auth', 'is_admin']);
Route::post('/skala/{id}/update', 'SkalaController@update')->middleware(['auth', 'is_admin']);
Route::get('/skala/{id}/del', 'SkalaController@delete')->middleware(['auth', 'is_admin']);
Route::get('/json/skala', 'SkalaController@json')->middleware(['auth', 'is_admin']);

// Halaman Periode
Route::get('/app/periode', 'PeriodeController@index')->middleware(['auth', 'is_admin']);
Route::post('/app/periode', 'PeriodeController@create')->middleware(['auth', 'is_admin']);
Route::get('/periode/{id}/edit', 'PeriodeController@edit')->middleware(['auth', 'is_admin']);
Route::post('/periode/{id}/update', 'PeriodeController@update')->middleware(['auth', 'is_admin']);
Route::get('/periode/{id}/del', 'PeriodeController@delete')->middleware(['auth', 'is_admin']);
Route::get('/json/periode', 'PeriodeController@json')->middleware(['auth', 'is_admin']);

// Kurikulum
Route::get('/app/kurikulum', 'KurikulumController@index')->middleware(['auth', 'is_admin']);
Route::post('/app/kurikulum', 'KurikulumController@create')->middleware(['auth', 'is_admin']);
Route::get('/kurikulum/{id}/edit', 'KurikulumController@edit')->middleware(['auth', 'is_admin']);
Route::post('/kurikulum/{id}/update', 'KurikulumController@update')->middleware(['auth', 'is_admin']);
Route::get('/kurikulum/{id}/del', 'KurikulumController@delete')->middleware(['auth', 'is_admin']);
Route::get('/json/kurikulum', 'KurikulumController@json')->middleware(['auth', 'is_admin']);

// Halaman Mata Kuliah
Route::get('/app/matakuliah', 'MatakuliahController@index')->middleware(['auth', 'is_admin']);
Route::post('/app/matakuliah', 'MatakuliahController@create')->middleware(['auth', 'is_admin']);
Route::post('app/matakuliah/filter', 'MatakuliahController@filter')->middleware(['auth', 'is_admin']);
Route::get('/makul/{id}/edit', 'MatakuliahController@edit')->middleware(['auth', 'is_admin']);
Route::post('/makul/{id}/update', 'MatakuliahController@update')->middleware(['auth', 'is_admin']);
Route::get('/makul/{id}/del', 'MatakuliahController@delete')->middleware(['auth', 'is_admin']);
Route::post('/makul/import', 'MatakuliahController@import')->middleware(['auth', 'is_admin']);
Route::get('/makul/export', 'MatakuliahController@export')->middleware(['auth', 'is_admin']);
Route::get('/json/makul', 'MatakuliahController@json')->middleware(['auth', 'is_admin']);

// Halaman Referensi tambahan
Route::get('/app/referensi', 'ReferensiController@index')->middleware(['auth', 'is_admin']);
Route::post('/referensi', 'ReferensiController@buat_referensi')->middleware(['auth', 'is_admin']);
Route::post('/kategori', 'ReferensiController@buat_kategori')->middleware(['auth', 'is_admin']);
Route::get('/kategori/{id}/del', 'ReferensiController@del_kategori')->middleware(['auth', 'is_admin']);
Route::get('/referensi/{id}/del', 'ReferensiController@del_referensi')->middleware(['auth', 'is_admin']);

// =========================================================== END MASTER DATA ================================//


// =========================================================== END SETTINGS ================================//

// Halaman Settings
// ID Aplikasi
Route::get('/app/id-app', 'UserController@app')->middleware(['auth', 'is_admin']);
Route::post('/app/id-app/{id}', 'UserController@logo')->middleware(['auth', 'is_admin']);
Route::post('/app/id-app/{id}/app', 'UserController@setApp')->middleware(['auth', 'is_admin']);

// Atur SMTP
Route::get('/app/smtp', 'SmtpController@index')->middleware(['auth', 'is_admin']);
Route::post('/app/smtp', 'SmtpController@ajax')->middleware(['auth', 'is_admin']);
Route::post('/app/smtp/{id}/update', 'SmtpController@store')->middleware(['auth', 'is_admin']);

// Akun  Pengguna
Route::get('/app/user', 'UserController@index')->middleware(['auth', 'is_admin']);
Route::post('/app/user/add', 'UserController@add')->middleware(['auth', 'is_admin']);
Route::get('/app/user/{id}', 'UserController@profil')->middleware(['auth', 'is_admin']);
Route::post('/app/user/create', 'UserController@create')->middleware(['auth', 'is_admin']);
Route::get('/app/user/{id}/blokir', 'UserController@blokir')->middleware(['auth', 'is_admin']);
Route::get('/app/user/{id}/act', 'UserController@aktif')->middleware(['auth', 'is_admin']);
Route::get('/json/user', 'UserController@json')->middleware(['auth', 'is_admin']);

// =========================================================== END SETTINGS ================================//
