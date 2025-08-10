<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class KelasController extends Controller
{
    public function index()
    {
        
        $title  = 'Kelas Perkuliahan';
        $app    = DB::table('setting_app')->first();
        $user   = Auth::user();

        return view('app.kelas.view', compact(['app', 'title', 'user']));
    }
}
