<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

class KurikulumController extends Controller
{
    public function index()
    {
        $title  = 'Kurikulum';
        $app    = DB::table('setting_app')->first();
        $user   = Auth::user();

        $filter = DB::table('prodi')->get();

        return view('app.kurikulum.view', compact(['app', 'title', 'user', 'filter']));
    }

    public function json()
    {
        // Ambil kombinasi unik prodi & kurikulum
        $kuriList = DB::table('kurikulum')
            ->join('prodi', 'kurikulum.kode_prodi', '=', 'prodi.kode_prodi')
            ->select(
                'kurikulum.*',
                'prodi.nama_prodi',
            )
            ->orderBy('kode_kurikulum')
            ->get();

        // Tambahkan total SKS untuk tiap kombinasi
        $kuriList = $kuriList->map(function ($item) {
            $item->total_sks = DB::table('mata_kuliah')
                ->where('kode_prodi', $item->kode_prodi)
                ->where('kode_kurikulum', $item->kode_kurikulum)
                ->sum('sks'); // Pastikan field-nya benar, misal `sks`
            return $item;
        });

        return DataTables::of($kuriList)
            ->addColumn('action', function ($kuri) {

                return '
                    <div class="input-group-text" style="background: unset; border:unset;padding: unset;">
                        <button data-id="' . $kuri->id . '" data-label="edit"  type="button" class="edit btn btn-sm btn-success py-0 font-size-11">Edit</button>
                        <button data-id="' . $kuri->id . '" data-nama="' . $kuri->kode_kurikulum . ' - ' . $kuri->nama_kurikulum . '" data-label="hps"  type="button" class="hps mx-1 btn btn-sm btn-danger py-0 font-size-11">Hapus</button>
                    </div>
                    ';

            })->make(true);


    }

    public function create(Request $request)
    {
        $rules = [
            'kode_kurikulum' => 'required|min:3|max:5',
            'nama_kurikulum' => 'required',
            'prodi' => 'required',
        ];

        $validator =  validator($request->all(), $rules);
        if ($validator->fails()) {
            return back()
                ->with('addKuri', 'Data Tidak Valid!')
                ->withErrors($validator)
                ->withInput();
        }

        $data = DB::table('kurikulum')->insert([

            'kode_kurikulum' => $request['kode_kurikulum'],
            'kode_prodi' => $request['prodi'],
            'nama_kurikulum' => $request['nama_kurikulum'],
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),

        ]);

        if ($data) {
            return redirect('/app/kurikulum')->with('success', 'Data berhasil disimpan! ');
        }

        return back()->with('info', 'Data Gagal Disimpan! ');
    }

    public function edit($id)
    {
        $cari = DB::table('kurikulum')
                ->where('id', $id)
                ->first();
        return $cari;
    }

    public function update(Request $request, $id)
    {
        $rules = [
            'kode_kurikulum' => 'required|min:3|max:20',
            'nama_kurikulum' => 'required',
            'kode_prodi' => 'required',
        ];

        $validator =  validator($request->all(), $rules);
        if ($validator->fails()) {
            return back()
                ->with('warning', 'Data Tidak Valid!')
                ->with('editKuri', 'Data Tidak Valid!')
                ->withErrors($validator)
                ->withInput();
        }


        $data = DB::table('kurikulum')->where('id', $id)->update([
            'kode_kurikulum' => $request['kode_kurikulum'],
            'kode_prodi' => $request['kode_prodi'],
            'nama_kurikulum' => $request['nama_kurikulum'],
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        if ($data) {
            return back()->with('success', 'Data berhasil diupdate! ');
        }

        return back()->with('info', 'Data Gagal Dimuat! ');
    }

    public function delete($id)
    {
        $kurikulum = DB::table('kurikulum')->where('id', $id)->first();

        if (!$kurikulum) {
            return back()->with('info', 'Data Kurikulum tidak ditemukan!');
        }

        if ($kurikulum) {
            // Hapus semua mata kuliah yang terkait
            DB::table('mata_kuliah')
                ->where('kode_kurikulum', $kurikulum->kode_kurikulum)
                ->where('kode_prodi', $kurikulum->kode_prodi)
                ->delete();

            // Hapus kurikulum-nya
            DB::table('kurikulum')->where('id', $id)->delete();

            return back()->with('success', 'Kurikulum dan Mata Kuliah terkait  berhasil dihapus! ');
        }

        return back()->with('info', 'Data Gagal Dimuat! ');
    }

}
