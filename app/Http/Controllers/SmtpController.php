<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class SmtpController extends Controller
{
    public function index()
    {
        
        $title  = 'Setting SMTP';
        $app    = DB::table('setting_app')->first();
        $user   = Auth::user();

        return view('app.smtp.view', compact(['app', 'title', 'user']));
    }

    // ON or OFF SMTP
    public function ajax(Request $request)
    {
        $cekSmtp = DB::table('setting_app')
                    ->whereNotNull(['driver','host', 'ssl_tls','port','username','pass','from'])
                    ->first();

        // Jika data kosong maka notifikasi tidak bisa diaktifkan 
        if ($cekSmtp != NULL) {
            if($request->notifikasi == 'on'){
                $save = DB::table('setting_app')->where('id', decrypt($request->id))->update([
                    'notifikasi'     => 'on',
                ]);
                $pesan = 'SMTP berhasil diaktifkan!';
                $notif = 'success';
            }
        }

        if ($cekSmtp == NULL) {
            return redirect('/app/smtp')->with('info', 'SMTP tidak valid!');
        }
        
            if($request->notifikasi == 'off'){
                $save = DB::table('setting_app')->where('id', decrypt($request->id))->update([
                    'notifikasi'     => 'off',
                ]);
                DB::table('users')->where('users.account_status', '0')->update([
                    'account_status'     => '1',
                ]);
                $pesan = 'SMTP Tidak Aktif!';
                $notif = 'info';
            }

            if ($save) {
                return back()->with($notif, $pesan);
            }
        

        return redirect('/app/smtp')->with('error', 'Terjadi Masalah! Data Gagal Dimuat!');
        
    }
    
    public function store(Request $request, $id)
    {
        $rules = [
            'driver' => 'required|min:3|max:255',
            'host' => 'required|min:3|max:255',
            'ssl_tls' => 'required|min:3|max:255',
            'port' => 'required|min:3|max:255',
            'from' => 'required|email|min:3|max:255',
            'username' => 'required|min:3|max:255',
            'pass' => 'required|min:3|max:255',
        ];

        $validator =  validator($request->all(), $rules);
        if ($validator->fails()) {
            return back()
                ->with('info', 'Data Tidak Valid!')
                ->withErrors($validator)
                ->withInput();
        }
 
        $data = DB::table('setting_app')->where('id', decrypt($id))->update([
            'driver' => $request['driver'],
            'host' => $request['host'],
            'ssl_tls' => $request['ssl_tls'],
            'port' => $request['port'],
            'from' => $request['from'],
            'username' => $request['username'],
            'pass' => encrypt($request['pass']),
        ]);

        if ($data) {
            return back()->with('success', 'Data berhasil diupdate! ');
        }
        
        return back()->with('info', 'Data Gagal Dimuat! ');
    }

}
