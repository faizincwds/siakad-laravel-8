<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    
    public function handle(Request $request, Closure $next)
    {

        if (auth()->check() && (auth()->user()->role != 0)) {
            // $hits = DB::table('laporan')
            //     ->select('users.*', 'laporan.*', 'lembaga.lembaga')
            //     ->join('lembaga', 'lembaga.kd_lembaga', '=', 'laporan.kd_lembaga')
            //     ->join('users', 'users.id', '=', 'laporan.kd_lembaga')
            //     ->where('users.blokir', '0')
            //     ->where('laporan.status', '1')
            //     ->where('laporan.perbaikan', '2')
            //     ->orderBy('laporan.created_at', 'desc')
            //     ->get()->count();

            //     if ($hits != session()->get('hits_info') ) {
            //         session()->forget('hits_info');
            //         session()->put('hits_info', $hits);
            //     }

        }

        if (auth()->check() && (auth()->user()->role == 0)) {
            // $hits = DB::table('laporan')
            // ->where('laporan.kd_lembaga', auth()->user()->id)
            //     ->where('laporan.status', '1')
            //     ->where('laporan.perbaikan', '>', '0')
            //     ->orderBy('updated_at', 'desc')
            //     ->get()->count();

            //     if ($hits != session()->get('hits_info')) {
            //         session()->forget('hits_info');
            //         session()->put('hits_info', $hits);
            //         // dd(session()->all());
            //     }


        }


        if (auth()->check() && (auth()->user()->blokir == 1 && auth()->user()->role != 1)) {
            
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('loginError', 'Anda telah diblokir dari sistem! silahkan hubungi Administrator jika terdapat masalah.');
        }
      
        if(!empty(DB::table('setting_app')->get()->first())){
            $cek = DB::table('setting_app')->get()->first();

            if ($cek->notifikasi == 'on' ) {

                if (auth()->check() && (auth()->user()->account_status == 0 && auth()->user()->role != 1)) {

                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();

                    return redirect()->route('login')->with('verify', 'Maaf Anda belum Konfirmasi Email! silahkan cek inbox/spam pada email yang telah di daftarkan.');
                }
                
            }
        }

        return $next($request);
               

    }
}
