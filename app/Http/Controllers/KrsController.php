<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class KrsController extends Controller
{
    public function index()
    {

        $title  = 'Kartu Rencana Studi';
        $app    = DB::table('setting_app')->first();
        $user   = Auth::user();
        return view('app.krs.view', compact(['app', 'title', 'user']));
    }
}
