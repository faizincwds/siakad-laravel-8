<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class LembagaController extends Controller
{

    public function index()
    {
        if (auth()->user()->role !=null OR auth()->user()->role <= 3 ) {

            $title  = 'Profil PT';
            $app    = DB::table('setting_app')->first();
            $user   = Auth::user();
            $lembaga = DB::table('lembaga')->first();

            return view('app.lembaga.view', compact(['app', 'title', 'user', 'lembaga']));

        }

        return back()->with('info', 'Data Gagal Dimuat! ');
    }

    public function create(Request $request)
    {
        if (auth()->user()->role !=null OR auth()->user()->role <= 3 ) {

            $rules = [
                'kd_lembaga' => 'required|min:4|max:10',
                'nama_lembaga' => 'required|min:5',
                'email' => 'required|email',
                'website' => 'required|min:3',
            ];

            $validator =  validator($request->all(), $rules);
            if ($validator->fails()) {
                return back()
                    ->with('addLembaga', 'Data Tidak Valid!')
                    ->with('warning', 'Data Tidak Valid!')
                    ->withErrors($validator)
                    ->withInput();
            }

            $data = DB::table('lembaga')->insert([
                    'kd_lembaga' => $request['kd_lembaga'],
                    'nama_lembaga' => $request['nama_lembaga'],
                    'telepon' => $request['telepon'],
                    'faximile' => $request['faximile'],
                    'email' => $request['email'],
                    'website' => $request['website'],
                    'jalan' => $request['jalan'],
                    'dusun' => $request['dusun'],
                    'rt_rw' => $request['rt_rw'],
                    'kelurahan' => $request['kelurahan'],
                    'kota' => $request['kota'],
                    'kode_pos' => $request['kode_pos'],
                ]);            
                
            if ($data) {
                return back()->with('success', 'Data Berhasil Diupdate! ');
            }
        
        } //end admin

        return back()->with('info', 'Data Gagal Dimuat! ');
    }
    
    public function update(Request $request, $id)
    {
        if (auth()->user()->role !=null OR auth()->user()->role <= 3 ) {

            $rules = [
                'kd_lembaga' => 'required|min:4|max:10',
                'nama_lembaga' => 'required|min:5',
                'email' => 'required|email',
                'website' => 'required|min:3',
            ];

            $validator =  validator($request->all(), $rules);
            if ($validator->fails()) {
                return back()
                    ->with('editLembaga', 'Data Tidak Valid!')
                    ->with('warning', 'Data Tidak Valid!')
                    ->withErrors($validator)
                    ->withInput();
            }

            $data = DB::table('lembaga')->where('kd_lembaga', $id)->update([
                    'nama_lembaga' => $request['nama_lembaga'],
                    'kd_lembaga' => $request['kd_lembaga'],
                    'telepon' => $request['telepon'],
                    'faximile' => $request['faximile'],
                    'email' => $request['email'],
                    'website' => $request['website'],
                    'jalan' => $request['jalan'],
                    'dusun' => $request['dusun'],
                    'rt_rw' => $request['rt_rw'],
                    'kelurahan' => $request['kelurahan'],
                    'kota' => $request['kota'],
                    'kode_pos' => $request['kode_pos'],
                ]);            
                
            if ($data) {
                return back()->with('success', 'Data Berhasil Diupdate! ');
            }
            
        
        } //end admin

        return back()->with('info', 'Data Gagal Dimuat! ');
    }

}
