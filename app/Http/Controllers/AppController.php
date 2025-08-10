<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Facades\Hash;

class AppController extends Controller
{

    public function index()
    {
        
        $title  = 'Dashboard';
        $app    = DB::table('setting_app')->first();
        $user   = Auth::user();
        return view('app.dashboard', compact(['app', 'title', 'user']));
    }

}
