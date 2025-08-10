<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Imports\ImportMatakuliah;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class TestController extends Controller
{
    public function index()
    {
        $mk    = DB::table('mata_kuliah')->get();

        return view('test-import', compact(['mk']));
    }
    
    public function import(Request $request){

         //VALIDASI
         $this->validate($request, [
                'file' => 'required|mimes:xls,xlsx'
            ]);

        if ($request->hasFile('file')) {
            
            $import = new ImportMatakuliah;
            
            $import->import($request->file('file'));

            if($import->failures()->isNotEmpty())
            {
                return back()->withFailures($import->failures());
            }

            return redirect()->back()->with('error', 'User Imported Successfully');
        }    

    }


}
