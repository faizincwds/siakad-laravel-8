<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class NilaiController extends Controller
{
    public function index()
    {
        
        $title  = 'Nilai Perkuliahan';
        $app    = DB::table('setting_app')->first();
        $user   = Auth::user();

        return view('app.nilai.view', compact(['app', 'title', 'user']));
    }
}
