<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class MahasiswaController extends Controller
{
    public function index()
    {

        $title  = 'Mahasiswa';
        $app    = DB::table('setting_app')->first();
        $user   = Auth::user();
        $prodi  = DB::table('prodi')->get();

        return view('app.mahasiswa.view', compact(['app', 'title', 'user', 'prodi']));
    }

    public function detail($id)
    {
        $app    = DB::table('setting_app')->first();
        $user   = Auth::user();
        $mhs    = DB::table('mahasiswa')
                    ->where('nim', $id)
                    ->first();
                    // dd($mhs);

        $title  = 'Detail Mahasiswa - ' . $mhs->nama_mahasiswa . ' | ' . $id;

        return view('app.mahasiswa.detail', compact(['app', 'title', 'user']));
    }


    public function json()
    {

             $mhs  = DB::table('mahasiswa')
                ->join('prodi', 'prodi.kd_prodi', '=', 'mahasiswa.kd_prodi')
                ->orderBy('mahasiswa.angkatan')
                ->get();


            return DataTables::of($mhs)
                ->addColumn('action', function ($mhs) {

                    return '
                        <div class="input-group-text" style="background: unset; border:unset;padding: unset;">
                            <a href="/app/mahasiswa/'. $mhs->nim. '/detail" type="button" target="_blank" class="Detail btn btn-sm btn-success py-0 font-size-11">Detail</a>
                        </div>
                        ';


                })->make(true);


    }

    // public function edit($id)
    // {
        // $cari = DB::table('mahasiswa')
        //         ->where('id_mhs', $id)
        //         ->first();
    //     return $cari;
    // }

    // public function create(Request $request)
    // {
    //     // dd($request->all());
    //     $request->validate([
    //         'nama' => 'required',
    //         'jenisKelamin' => 'required',
    //         'jabatan' => 'required',
    //         'prodi' => 'required',
    //         'statusmhs' => 'required',
    //     ]);

    //     $data = DB::table('mahasiswa')->insert([

    //         'nim' => $request['nim'],
    //         'nama_mhs' => $request['nama'],
    //         'jenis_kelamin' => $request['jenisKelamin'],
    //         'jabatan' => $request['jabatan'],
    //         'kd_prodi' => $request['prodi'],
    //         'status_mhs' => $request['statusmhs'],
    //         'created_at' => date('Y-m-d H:i:s'),
    //         'updated_at' => date('Y-m-d H:i:s'),

    //     ]);

    //     if ($data) {
    //         return back()->with('success', 'Data Berhasil Disimpan! ');
    //     }

    //     return back()->with('error', 'Maaf Terjadi Kesalahan. Data Gagal Disimpan! ');
    // }


    // public function update(Request $request, $id)
    // {
    //     // dd($request->all());
    //     $request->validate([
    //         'nama' => 'required',
    //         'jenisKelamin' => 'required',
    //         'jabatan' => 'required',
    //         'prodi' => 'required',
    //         'statusmhs' => 'required',
    //     ]);


    //     $data = DB::table('mahasiswa')->where('id_mhs', $id)->update([
    //         'nim' => $request['nim'],
    //         'nama_mhs' => $request['nama'],
    //         'jenis_kelamin' => $request['jenisKelamin'],
    //         'jabatan' => $request['jabatan'],
    //         'kd_prodi' => $request['prodi'],
    //         'status_mhs' => $request['statusmhs'],
    //         'updated_at' => date('Y-m-d H:i:s'),
    //     ]);

    //     if ($data) {
    //         return back()->with('success', 'Data Berhasil Diupdate! ');
    //     }


    //     return back()->with('error', 'Maaf Terjadi Kesalahan. Data Gagal Dimuat! ');
    // }

    // public function delete($id)
    // {
    //     $hps = DB::table('mahasiswa')->where('id_mhs', $id)->delete();

    //     if ($hps) {
    //         return back()->with('success', 'Data Berhasil Dihapus! ');
    //     }

    //     return back()->with('error', 'Maaf Terjadi Kesalahan. Data Gagal Dimuat! ');
    // }
}
