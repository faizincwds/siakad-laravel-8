<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class BayarController extends Controller
{
    public function index()
    {
        
        $title  = 'Pembayaran';
        $app    = DB::table('setting_app')->first();
        $user   = Auth::user();


        return view('app.bayar.view', compact(['app', 'title', 'user']));
    }
}
