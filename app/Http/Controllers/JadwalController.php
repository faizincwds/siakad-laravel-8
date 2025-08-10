<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class JadwalController extends Controller
{
    public function index()
    {
        
        $title  = 'Atur Jadwal';
        $app    = DB::table('setting_app')->first();
        $user   = Auth::user();

        $lembaga = DB::table('lembaga')
            ->leftJoin('users', 'users.id', '=', 'lembaga.kd_lembaga')
            ->where('lembaga.kd_lembaga', $user->id)
            ->first();

        return view('app.jadwal.view', compact(['app', 'title', 'user', 'lembaga']));
    }
}
