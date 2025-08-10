<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class PeriodeController extends Controller
{
    public function index()
    {

        $title  = 'Periode';
        $app    = DB::table('setting_app')->first();
        $periode  = DB::table('periode')->get();
        $user   = Auth::user();

        return view('app.periode.view', compact(['app', 'title', 'user', 'periode']));
    }

    public function json()
    {

        $periode  = DB::table('periode')->get();

            return DataTables::of($periode)
                ->addColumn('action', function ($periode) {

                    return '
                        <div class="input-group-text" style="background: unset; border:unset;padding: unset;">
                            <button data-id="' . $periode->id_periode . '" data-nama="' . $periode->nama_periode . '" data-label="edit"  type="button" class="edit btn btn-sm btn-success py-0 font-size-11">Edit</button>
                            <button data-id="' . $periode->id_periode . '" data-nama="' . $periode->nama_periode. ' ' .$periode->keterangan . '" data-label="hps"  type="button" class="hps mx-1 btn btn-sm btn-danger py-0 font-size-11">Hapus</button>
                        </div>
                        ';


                })->make(true);

        return redirect('/');
    }

    public function create(Request $request)
    {
        $rules = [
            'kode' => 'required|min:5|max:5|unique:periode,kd_periode',
            'nama' => 'required|min:4|max:10',
            'semester' => 'required',
        ];

        $validator =  validator($request->all(), $rules);
        if ($validator->fails()) {
            return back()
                ->with('addPeriode', 'Data Tidak Valid!')
                ->withErrors($validator)
                ->withInput();
        }


        $data = DB::table('periode')->insert([

            'kd_periode' => $request['kode'],
            'nama_periode' => $request['nama'],
            'keterangan' => $request['semester'],
            // 'created_at' => date('Y-m-d H:i:s'),
            // 'updated_at' => date('Y-m-d H:i:s'),

        ]);

        if ($data) {
            return redirect('/app/periode')->with('success', 'Data berhasil disimpan! ');
        }

        return back()->with('info', 'Data Gagal Disimpan! ');
    }

    public function edit($id)
    {
        $cari = DB::table('periode')
                ->where('id_periode', $id)
                ->first();
        // return response()->json($cari);
        return $cari;
    }

    public function update(Request $request, $id)
    {
        $rules = [
            'kode_periode' => 'required|min:5|max:5',
            'periode' => 'required|min:4|max:9',
            'semester' => 'required',
        ];

        $validator =  validator($request->all(), $rules);
        if ($validator->fails()) {
            return back()
                ->with('warning', 'Data Tidak Valid!')
                ->with('editPeriode', 'Data Tidak Valid!')
                ->withErrors($validator)
                ->withInput();
        }

        $data = DB::table('periode')->where('id_periode', $id)->update([
            'kd_periode' => $request['kode_periode'],
            'nama_periode' => $request['periode'],
            'keterangan' => $request['semester'],
        ]);

        if ($data) {
            return back()->with('success', 'Data berhasil diupdate! ');
        }


        return back()->with('info', 'Data Gagal Dimuat! ');
    }

    public function delete($id)
    {
        $hps = DB::table('periode')->where('id_periode', $id)->delete();

        if ($hps) {
            return back()->with('success', 'Data berhasil dihapus! ');
        }

        return back()->with('info', 'Data Gagal Dimuat! ');
    }
}
