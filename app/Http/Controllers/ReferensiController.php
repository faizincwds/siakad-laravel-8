<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ReferensiController extends Controller
{
    public function index()
    {
        
        $title  = 'Referensi';
        $app    = DB::table('setting_app')->first();
        $user   = Auth::user();
        
        $referensi   = DB::table('kat_referensi')->orderBy('kd_kategori','ASC')->get();
        $kategori    = DB::table('kat_ref')->get();

        return view('app.referensi.view', compact(['app', 'title', 'user', 'referensi','kategori']));
    }

    public function buat_kategori(Request $request)
    {
        $rules = [
            'nama_kategori' => 'required|unique:kat_ref,kd_kategori',
        ];

        $validator =  validator($request->all(), $rules);
        if ($validator->fails()) {
            return back()
                ->with('kategori', 'Data Tidak Valid!')
                ->with('warning', 'Data Tidak Valid!')
                ->withErrors($validator)
                ->withInput();
        }

        $data = DB::table('kat_ref')->insert([
            'kd_kategori' => $request['nama_kategori'],
        ]); 

        if ($data) {
            return back()->with('success', 'Data berhasil disimpan! ');
        }

        return back()->with('info', 'Data Gagal Disimpan! ');
    }
    
    public function buat_referensi(Request $request)
    {
        // from `kat_referensi` where `referensi` = IPA AND kd_kategori = isi
        $rules = [
            'kode'  =>'required|max:20',
            'nama_referensi' => 'required|min:3|unique:kat_referensi,referensi,null,id,kd_kategori,' . $request->kode,
            'kode_referensi'  =>'required|max:20',
        ];

        $validator =  validator($request->all(), $rules);
        if ($validator->fails()) {
            return redirect('/app/referensi#referensiTab')
                ->with('referensi', 'Data Tidak Valid!')
                ->with('warning', 'Data Tidak Valid!')
                ->withErrors($validator)
                ->withInput();
        }

        $data = DB::table('kat_referensi')->insert([
            'kd_kategori' => $request['kode'],
            'referensi' => $request['nama_referensi'],
            'kode_referensi' => $request['kode_referensi'],
        ]);

        if ($data) {
            return redirect('/app/referensi#referensiTab')->with('success', 'Data berhasil disimpan! ');
        }

        return back()->with('info', 'Data Gagal Disimpan! ');
    }

    public function del_kategori($id)
    {
        
        $hps = DB::table('kat_ref')->where('kd_kategori', $id)->delete();
        if ($hps) {
            DB::table('kat_referensi')->where('kd_kategori', $id)->delete();
            return redirect('/app/referensi#kategoriTab')->with('success', 'Data berhasil dihapus! ');
        }

        return redirect('/app/referensi#kategoriTab')->with('info', 'Data Gagal Dimuat! ');
    }

    public function del_referensi($id)
    {
        $hps = DB::table('kat_referensi')->where('id_ref', $id)->delete();
        
        if ($hps) {
            return redirect('/app/referensi#referensiTab')->with('success', 'Data berhasil dihapus! ');
        }

        return redirect('/app/referensi#referensiTab')->with('info', 'Data Gagal Dimuat! ');
    }
}
