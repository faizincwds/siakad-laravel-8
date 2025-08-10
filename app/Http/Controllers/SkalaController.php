<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class SkalaController extends Controller
{
    public function index()
    {

        $title  = 'Skala Nilai';
        $app    = DB::table('setting_app')->first();
        $user   = Auth::user();

        return view('app.skala.view', compact(['app', 'title', 'user']));
    }

    public function json()
    {

        $skala  = DB::table('skala_nilai')
                ->orderBy('nilai_max','ASC')
                ->get();

            return DataTables::of($skala)
                ->addColumn('action', function ($skala) {

                    return '
                        <div class="input-group-text" style="background: unset; border:unset;padding: unset;">
                            <button data-id="' . $skala->id_skala . '" data-nama="' . $skala->nilai_huruf . '" data-label="edit"  type="button" class="edit btn btn-sm btn-success py-0 font-size-11">Edit</button>
                            <button data-id="' . $skala->id_skala . '" data-nama="' . $skala->nilai_huruf . '" data-label="hps"  type="button" class="hps mx-1 btn btn-sm btn-danger py-0 font-size-11">Hapus</button>
                        </div>
                        ';


                })->make(true);

        return redirect('/');
    }

    public function edit($id)
    {
        $cari = DB::table('skala_nilai')
                ->where('id_skala', $id)
                ->first();
        return $cari;
    }

    public function create(Request $request)
    {
        $rules = [
            'min' => 'min:1|max:3|required',
            'max' => 'min:2|max:3|required',
            'huruf' => 'required|unique:skala_nilai,nilai_huruf',
            'bobot' => 'min:4|max:4|required',
        ];

        $validator =  validator($request->all(), $rules);
        if ($validator->fails()) {
            return back()
                ->with('addSkala', 'Data Tidak Valid!')
                ->withErrors($validator)
                ->withInput();

        }


        $data = DB::table('skala_nilai')->insert([

            'nilai_min' => $request['min'],
            'nilai_max' => $request['max'],
            'nilai_huruf' => $request['huruf'],
            'nilai_bobot' => $request['bobot'],
            'predikat' => $request['predikat'],

        ]);

        if ($data) {
            return back()->with('success', 'Data berhasil disimpan! ');
        }

        return back()->with('info', 'Data Gagal Dimuat! ');
    }

    public function update(Request $request, $id)
    {
        $rules = [
            'nilai_min' => 'min:1|max:3|required',
            'nilai_max' => 'min:2|max:3|required',
            'nilai_huruf' => 'required',
            'nilai_bobot' => 'min:4|max:4|required',
        ];

        $validator =  validator($request->all(), $rules);
        if ($validator->fails()) {
            return back()
                ->with('warning', 'Data Tidak Valid!')
                ->with('editSkala', 'Data Tidak Valid!')
                ->withErrors($validator)
                ->withInput();
        }

        $data = DB::table('skala_nilai')->where('id_skala', $id)->update([
            'nilai_min' => $request['nilai_min'],
            'nilai_max' => $request['nilai_max'],
            'nilai_huruf' => $request['nilai_huruf'],
            'nilai_bobot' => $request['nilai_bobot'],
            'predikat' => $request['predikat'],
        ]);

        if ($data) {
            return back()->with('success', 'Data berhasil diupdate! ');
        }


        return back()->with('info', 'Data Gagal Dimuat!');
    }

    public function delete($id)
    {
        $hps = DB::table('skala_nilai')->where('id_skala', $id)->delete();

        if ($hps) {
            return back()->with('success', 'Data berhasil dihapus! ');
        }

        return back()->with('info', 'Data Gagal Dimuat!');
    }
}
