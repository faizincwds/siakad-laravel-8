<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\Session\Session;

class LoginController extends Controller
{

    public function index()
    {
        $title = 'LOGIN';
        $app    = DB::table('setting_app')->first();

        return view('login', compact(['app','title']));
    }

    protected function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|min:5',
            'password' => 'required',
        ]);

        $cek = DB::table('users')
                ->where('username', $request['username'])
                ->first();

            if (Auth::attempt($credentials)) {

                if ($cek->blokir == 1) {
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();

                    return redirect()->route('login')->with('loginError', 'Anda telah diblokir dari sistem! silahkan hubungi Administrator jika terdapat masalah.');
                }

                return redirect()->intended('/app')->with('success', 'Anda berhasil login!');
            }

        // else
        return back()->with('loginError', 'Email atau Password Salah!');

    }

    public function logout(Request $request)
    {

    
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        // dd($request->session());
        return redirect('/');
    }
}
