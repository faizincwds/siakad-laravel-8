<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ProdiController extends Controller
{
    public function index()
    {

        $title  = 'Program Studi';
        $app    = DB::table('setting_app')->first();
        $prodi  = DB::table('prodi')->get();
        $user   = Auth::user();

        return view('app.prodi.view', compact(['app', 'title', 'user', 'prodi']));
    }

    public function json()
    {

        $prodi  = DB::table('prodi')->get();

            return DataTables::of($prodi)
                ->addColumn('action', function ($prodi) {

                    return '
                        <div class="input-group-text" style="background: unset; border:unset;padding: unset;">
                            <button data-id="' . $prodi->id_prodi . '" data-nama="' . $prodi->nama_prodi . '" data-label="edit"  type="button" class="edit btn btn-sm btn-success py-0 font-size-11">Edit</button>
                            <button data-id="' . $prodi->kd_prodi . '" data-nama="' . $prodi->kd_prodi . ' - ' . $prodi->nama_prodi. '" data-label="hps"  type="button" class="hps mx-1 btn btn-sm btn-danger py-0 font-size-11">Hapus</button>
                        </div>
                        ';


                })->make(true);

        return redirect('/');
    }

    public function edit($id)
    {
        $cari = DB::table('prodi')
                ->where('id_prodi', $id)
                ->first();
        // return response()->json($cari);
        return $cari;
    }

    public function create(Request $request)
    {
        $rules = [
            'kode' => 'required|min:3|unique:prodi,kd_prodi',
            'nama' => 'required',
            'jenjang' => 'required|min:2',
            'akreditasi' => 'required',
            'kepala' => 'required',
        ];

        $validator =  validator($request->all(), $rules);
        if ($validator->fails()) {
            return back()
                ->with('addProdi', 'Data Tidak Valid!')
                ->with('warning', 'Data Tidak Valid!')
                ->withErrors($validator)
                ->withInput();
        }

        $data = DB::table('prodi')->insert([

            'kd_prodi' => $request['kode'],
            'nama_prodi' => $request['nama'],
            'jenjang' => $request['jenjang'],
            'akreditasi' => $request['akreditasi'],
            'kepala' => $request['kepala'],

        ]);

        if ($data) {
            return back()->with('success', 'Data berhasil disimpan! ');
        }

        return back()->with('info', 'Data Gagal Dimuat! ');
    }

    public function update(Request $request, $id)
    {
        $rules = [
            'kode_prodi'    => 'required|min:3',
            'nama_prodi'    => 'required',
            'jenjang_studi' => 'required|min:2',
            'akre'          => 'required',
            'kepala_prodi'  => 'required',
        ];

        $validator =  validator($request->all(), $rules);
        if ($validator->fails()) {
            return back()
                ->with('warning', 'Data Tidak Valid!')
                ->with('editProdi', 'Data Tidak Valid!')
                ->withErrors($validator)
                ->withInput();
        }


        $data = DB::table('prodi')->where('id_prodi', $id)->update([
            'kd_prodi' => $request['kode_prodi'],
            'nama_prodi' => $request['nama_prodi'],
            'jenjang' => $request['jenjang_studi'],
            'akreditasi' => $request['akre'],
            'kepala' => $request['kepala_prodi'],
        ]);

        if ($data) {
            return back()->with('success', 'Data berhasil diupdate! ');
        }

        return back()->with('info', 'Data Gagal Dimuat! ');
    }

    public function delete($id)
    {
        $hps = DB::table('prodi')->where('kd_prodi', $id)->delete();
        DB::table('mata_kuliah')->where('kd_prodi', $id)->delete();
        DB::table('dosen')->where('kd_prodi', $id)->delete();

        if ($hps) {
            return back()->with('success', 'Data berhasil dihapus! ');
        }

        return back()->with('info', 'Data Gagal Dimuat! ');
    }
}
