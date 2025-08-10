<?php

namespace Database\Seeders;

use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

use Faker\Factory as Faker;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */ // \App\Models\User::factory(10)->create();

     public function run(){

        DB::table('users')->insert([
            'id' => Str::uuid(),
            'username'   =>  'admin',
            'nama'       =>  'Administrator',
            'password'   =>  bcrypt('admin'),
            'email'      => 'admin@domain.com',
            'role'       =>'1',
            'account_status' => '1',

        ]);

        DB::table('lembaga')->insert([
            'kd_lembaga' => '213622',
            'nama_lembaga' => 'STIT Tunas Bangsa Banajrnegara',
            'email' => 'admin@domain.com',
        ]);

        DB::table('setting_app')->insert([
            'fav_app' => '8zKJ1LIPSLZHIQgUSX9V_1689920220.png',
            'logo_app' => '7v6cRJDZG2S2Lrchab1L_1690010936.png',
            'logo_web' => 'adxLIV1aYhkJXw8Yuvp8_1690010960.png',

            'nama_app' => 'SIAKAD',
            'meta_app' => 'Sistem Informasi Akademik',
            'keyword_app' => 'siakad, sim siakad, sistem informasi akademik',
            'copyright' => 'Faizin Ahmad',
            'telp' => '+62 83154800533',
            'jam' => 'Senin-Jumat: 08:00 -16:00 WIB',
            'alamat' => 'Alamat Siakad',
            'email_app' => 'admin@domain.com',
            'maps' => 'Link Maps',

            'driver' => 'smtp',
            'host' => 'smtp.mailtrap.io',
            'ssl_tls' => 'tls',
            'port' => '2525',
            'username' => '61b9387df61398',
            'from' => 'admin@domain.com',
            'pass' => 'eyJpdiI6IlJBdFc3anM1RThNbWJUbWZmVDN2d1E9PSIsInZhbHVlIjoiU1ZmRXNHMWdpd3QrUGpHV01iM0JrRVRmTStKRTUxOXMwdlhwOXVXMWlNcz0iLCJtYWMiOiI2ZGIwNmQ1NzFlY2FlN2U3YjJkZmRmOTNlMTNmYTdlNTlhM2U2NGE5NDE3OTRiNGY0OTdjMmRmOTBmNzU0NTdhIiwidGFnIjoiIn0=',

        ]);

        //SAMPLE jika tidak digunakan dihapus saja

         DB::table('dosen')->insert([
            'id_dosen' => Str::uuid(),
            'nama_dosen' => 'Dr. Siti Nurhaliza, M.Pd',
            'tempat_lahir' => 'Yogyakarta',
            'tanggal_lahir' => '1980-06-12',
            'jenis_kelamin' => 'P',
            'nidn' => '1234567890',
            'nama_ibu_kandung' => 'Siti Maryam',
            'nik' => '1234567890123456',
            'nip' => '197806122008012001',
            'npwp' => '123456789012345',
            'kode_agama' => 1,
            'kode_status_aktif' => 1,
            'kode_jenis_sdm' => 2,
            'no_sk_cpns' => 'SK-CPNS-001',
            'tanggal_sk_cpns' => '2008-01-01',
            'no_sk_pengangkatan' => 'SK-AKTIF-001',
            'mulai_sk_pengangkatan' => '2008-02-01',
            'kode_lembaga_pengangkatan' => 1,
            'kode_pangkat_golongan' => 3,
            'kode_sumber_gaji' => 1,
            'jalan' => 'Jl. Merdeka No. 12',
            'dusun' => 'Dusun Indah',
            'rt' => 2,
            'rw' => 1,
            'ds_kel' => 'Kelurahan Mawar',
            'kode_pos' => '55281',
            'kode_wilayah' => '337401',
            'telepon' => '0274123456',
            'handphone' => '081234567890',
            'email' => 'siti.nurhaliza@kampus.ac.id',
            'status_pernikahan' => true,
            'nama_suami_istri' => 'Dr. Ahmad Fauzi',
            'nip_suami_istri' => '197805052009121001',
            'tanggal_mulai_pns' => '2009-01-02',
            'kode_pekerjaan_suami_istri' => 9,
            'mampu_handle_kebutuhan_khusus' => true,
            'mampu_handle_braille' => false,
            'mampu_handle_bahasa_isyarat' => true,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        DB::table('mahasiswa')->insert([
            'id_mahasiswa' => Str::uuid(),
            'nama_mahasiswa' => 'Ahmad Setiawan',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Banjarnegara',
            'tanggal_lahir' => '2003-01-15',
            'kode_agama' => 1,
            'nik' => '3374091501030001',
            'nisn' => '0025678901',
            'npwp' => null,
            'kewarganegaraan' => 'ID',
            'jalan' => 'Jl. Mawar No.10',
            'dusun' => 'Kebonagung',
            'rt' => 2,
            'rw' => 4,
            'kelurahan' => 'Bawang',
            'kode_pos' => 53471,
            'kode_wilayah' => '33040601',
            'kode_jenis_tinggal' => 1,
            'kode_alat_transportasi' => 3,
            'telepon' => null,
            'handphone' => '081234567890',
            'email' => 'ahmad.setiawan@example.com',
            'penerima_kps' => 0,
            'nomor_kps' => null,
            'nik_ayah' => '3374091501700001',
            'nama_ayah' => 'Slamet Riyadi',
            'tanggal_lahir_ayah' => '1970-05-10',
            'kode_pendidikan_ayah' => 5,
            'kode_pekerjaan_ayah' => 6,
            'kode_penghasilan_ayah' => 3,
            'nik_ibu' => '3374091501750002',
            'nama_ibu_kandung' => 'Siti Aminah',
            'tanggal_lahir_ibu' => '1975-09-20',
            'kode_pendidikan_ibu' => 5,
            'kode_pekerjaan_ibu' => 7,
            'kode_penghasilan_ibu' => 3,
            'nama_wali' => null,
            'tanggal_lahir_wali' => null,
            'kode_pendidikan_wali' => null,
            'kode_pekerjaan_wali' => null,
            'kode_penghasilan_wali' => null,
            'kode_kebutuhan_khusus_mahasiswa' => 0,
            'kode_kebutuhan_khusus_ayah' => 0,
            'kode_kebutuhan_khusus_ibu' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // REFERENSI
        DB::table('ref_agama')->insert([
            ['kode' => 1, 'nama_agama' => 'Islam'],
            ['kode' => 2, 'nama_agama' => 'Kristen'],
            ['kode' => 3, 'nama_agama' => 'Katolik'],
            ['kode' => 4, 'nama_agama' => 'Hindu'],
            ['kode' => 5, 'nama_agama' => 'Buddha'],
            ['kode' => 6, 'nama_agama' => 'Konghucu'],
            ['kode' => 9, 'nama_agama' => 'Lainnya'],
        ]);

        DB::table('ref_jenis_tinggal')->insert([
            ['kode' => 1, 'nama_jenis_tinggal' => 'Bersama orang tua'],
            ['kode' => 2, 'nama_jenis_tinggal' => 'Wali'],
            ['kode' => 3, 'nama_jenis_tinggal' => 'Kos'],
            ['kode' => 4, 'nama_jenis_tinggal' => 'Asrama'],
            ['kode' => 5, 'nama_jenis_tinggal' => 'Panti asuhan'],
            ['kode' => 6, 'nama_jenis_tinggal' => 'Lainnya'],
        ]);

        DB::table('ref_alat_transportasi')->insert([
            ['kode' => 1, 'nama_alat_transportasi' => 'Jalan kaki'],
            ['kode' => 2, 'nama_alat_transportasi' => 'Sepeda'],
            ['kode' => 3, 'nama_alat_transportasi' => 'Sepeda motor'],
            ['kode' => 4, 'nama_alat_transportasi' => 'Mobil pribadi'],
            ['kode' => 5, 'nama_alat_transportasi' => 'Angkutan umum/bus/pete-pete'],
            ['kode' => 6, 'nama_alat_transportasi' => 'Kereta api'],
            ['kode' => 7, 'nama_alat_transportasi' => 'Ojek'],
            ['kode' => 8, 'nama_alat_transportasi' => 'Andong/bendi/sado/dokar/delman'],
            ['kode' => 9, 'nama_alat_transportasi' => 'Perahu penyeberangan'],
            ['kode' => 10, 'nama_alat_transportasi' => 'Lainnya'],
        ]);

        DB::table('ref_pendidikan')->insert([
            ['kode' => 1, 'nama_pendidikan' => 'Tidak sekolah'],
            ['kode' => 2, 'nama_pendidikan' => 'Putus SD'],
            ['kode' => 3, 'nama_pendidikan' => 'SD Sederajat'],
            ['kode' => 4, 'nama_pendidikan' => 'SMP Sederajat'],
            ['kode' => 5, 'nama_pendidikan' => 'SMA Sederajat'],
            ['kode' => 6, 'nama_pendidikan' => 'D1'],
            ['kode' => 7, 'nama_pendidikan' => 'D2'],
            ['kode' => 8, 'nama_pendidikan' => 'D3'],
            ['kode' => 9, 'nama_pendidikan' => 'D4/S1'],
            ['kode' => 10, 'nama_pendidikan' => 'S2'],
            ['kode' => 11, 'nama_pendidikan' => 'S3'],
        ]);

        DB::table('ref_pekerjaan')->insert([
            ['kode' => 1, 'nama_pekerjaan' => 'Tidak bekerja'],
            ['kode' => 2, 'nama_pekerjaan' => 'Nelayan'],
            ['kode' => 3, 'nama_pekerjaan' => 'Petani'],
            ['kode' => 4, 'nama_pekerjaan' => 'Peternak'],
            ['kode' => 5, 'nama_pekerjaan' => 'PNS/TNI/POLRI'],
            ['kode' => 6, 'nama_pekerjaan' => 'Karyawan Swasta'],
            ['kode' => 7, 'nama_pekerjaan' => 'Pedagang Kecil'],
            ['kode' => 8, 'nama_pekerjaan' => 'Pedagang Besar'],
            ['kode' => 9, 'nama_pekerjaan' => 'Wiraswasta'],
            ['kode' => 10, 'nama_pekerjaan' => 'Wirausaha'],
            ['kode' => 11, 'nama_pekerjaan' => 'Buruh'],
            ['kode' => 12, 'nama_pekerjaan' => 'Pensiunan'],
            ['kode' => 13, 'nama_pekerjaan' => 'Lainnya'],
        ]);

        DB::table('ref_penghasilan')->insert([
            ['kode' => 1, 'nama_penghasilan' => '< 500.000'],
            ['kode' => 2, 'nama_penghasilan' => '500.000 - 999.999'],
            ['kode' => 3, 'nama_penghasilan' => '1 juta - 1.999.999'],
            ['kode' => 4, 'nama_penghasilan' => '2 juta - 4.999.999'],
            ['kode' => 5, 'nama_penghasilan' => '5 juta - 20 juta'],
            ['kode' => 6, 'nama_penghasilan' => '> 20 juta'],
        ]);

        DB::table('ref_kebutuhan_khusus')->insert([
            ['kode' => 0, 'nama_kebutuhan_khusus' => 'Tidak ada'],
            ['kode' => 1, 'nama_kebutuhan_khusus' => 'Netra'],
            ['kode' => 2, 'nama_kebutuhan_khusus' => 'Rungu'],
            ['kode' => 3, 'nama_kebutuhan_khusus' => 'Grahita ringan'],
            ['kode' => 4, 'nama_kebutuhan_khusus' => 'Grahita sedang'],
            ['kode' => 5, 'nama_kebutuhan_khusus' => 'Daksa ringan'],
            ['kode' => 6, 'nama_kebutuhan_khusus' => 'Daksa sedang'],
            ['kode' => 7, 'nama_kebutuhan_khusus' => 'Laras'],
            ['kode' => 8, 'nama_kebutuhan_khusus' => 'Wicara'],
            ['kode' => 9, 'nama_kebutuhan_khusus' => 'Tuna ganda'],
            ['kode' => 10, 'nama_kebutuhan_khusus' => 'Hiperaktif'],
            ['kode' => 11, 'nama_kebutuhan_khusus' => 'Cerdas istimewa'],
            ['kode' => 12, 'nama_kebutuhan_khusus' => 'Bakat istimewa'],
            ['kode' => 13, 'nama_kebutuhan_khusus' => 'Kesulitan belajar'],
            ['kode' => 14, 'nama_kebutuhan_khusus' => 'Narkoba'],
            ['kode' => 15, 'nama_kebutuhan_khusus' => 'Indigo'],
            ['kode' => 16, 'nama_kebutuhan_khusus' => 'Down Syndrome'],
            ['kode' => 17, 'nama_kebutuhan_khusus' => 'Autis'],
        ]);

        // KURIKULUM

        DB::table('periode')->insert([
            'kode_periode' => '20231',
            'nama_periode' => '2023/2024',
            'keterangan' => 'Ganjil',
        ]);

        DB::table('kurikulum')->insert([
            ['kode_kurikulum' => '2017', 'nama_kurikulum'=>'Kurikulum 2017', 'kode_prodi'=>'86231'],
            ['kode_kurikulum' => '2017', 'nama_kurikulum'=>'Kurikulum 2017', 'kode_prodi'=>'86232'],
            ['kode_kurikulum' => '2024', 'nama_kurikulum'=>'Kurikulum 2024', 'kode_prodi'=>'86231'],
            ['kode_kurikulum' => '2024', 'nama_kurikulum'=>'Kurikulum 2024', 'kode_prodi'=>'86232'],

        ]);

        DB::table('prodi')->insert([
            ['kode_prodi' => '86231', 'nama_prodi' => 'Manajemen Pendidikan Islam'],
            ['kode_prodi' => '86232', 'nama_prodi' => 'Pendidikan Guru Madrasah Ibtidaiyah'],
        ]);

        // DB::table('mata_kuliah')->insert([
        //     ['kode_mk' => 'MK001', 'nama_mk' => 'Pendidikan Agama', 'sks' => 2, 'semester' => 1, 'kode_prodi' => '86032', 'kode_kurikulum' => '2017'],
        // ]);

     }




    //  public function run(){

    //   $faker = Faker::create('id_ID');
    //     for ($i=0; $i < 5; $i++) {
    //         $dt = DB::table('dosen')->insert([
    //             'nidn' => $faker->numberBetween(1111111, 99999999),
    //             'nama_dosen' => $faker->name,
    //             'jenis_kelamin' => $faker->randomElement(['L', 'P']),
    //             'jabatan' => $faker->jobTitle,
    //             'kd_prodi' => $faker->randomElement([86231, 86232, 86233, 86234]),
    //             'status_dosen' => $faker->randomElement(['Dosen Tetap', 'Dosen Tidak Tetap']),
    //         ]);

    //     }

    //     // for ($i=0; $i < 4; $i++) {
    //     //     DB::table('prodi')->insert([
    //     //         'kd_prodi' => $faker->unique()->randomElement([86231, 86232, 86233, 86234]),
    //     //         'nama_prodi' => $faker->randomElement(['Manajemen Pendidikan Islam', 'Pendidikan Guru Madrasah Ibtidaiyah', 'Informatika', 'Sistem Informasi']),
    //     //         'jenjang' => 'S1',
    //     //         'akreditasi'    => $faker->randomElement(['Baik','Baik Sekali','Unggul']),
    //     //         'kepala'    => $faker->name,
    //     //     ]);

    //     // }

    //  }


}
