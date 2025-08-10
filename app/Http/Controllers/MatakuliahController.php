<?php

namespace App\Http\Controllers;

use App\Imports\ImportMakul;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;

class MatakuliahController extends Controller
{
    public function index()
    {
        $title  = 'Mata Kuliah';
        $app    = DB::table('setting_app')->first();
        $user   = Auth::user();

        // Ambil kombinasi unik prodi & kurikulum
        $filter = DB::table('kurikulum')
            ->join('prodi', 'kurikulum.kode_prodi', '=', 'prodi.kode_prodi')
            ->select(
                'kurikulum.*',
                'prodi.nama_prodi',
            )
            ->orderBy('kode_kurikulum')
            ->get();

        // Tambahkan total SKS untuk tiap kombinasi
        $filter = $filter->map(function ($item) {
            $item->total_sks = DB::table('mata_kuliah')
                ->where('kode_prodi', $item->kode_prodi)
                ->where('kode_kurikulum', $item->kode_kurikulum)
                ->sum('sks'); // Pastikan field-nya benar, misal `sks`
            return $item;
        });


        return view('app.matakuliah.view', compact(['app', 'title', 'user', 'filter']));
    }

    public function json()
    {

        if (!empty(session()->has('prodi') OR session()->has('kurikulum'))) {

            $mk  = DB::table('mata_kuliah')
                    ->join('prodi', 'mata_kuliah.kode_prodi',  '=', 'prodi.kode_prodi')
                    ->join('kurikulum', function($join) {
                        $join->on('mata_kuliah.kode_prodi', '=', 'kurikulum.kode_prodi')
                            ->on('mata_kuliah.kode_kurikulum', '=', 'kurikulum.kode_kurikulum');
                    })
                    ->select(
                        'mata_kuliah.id as id_mk',
                        'mata_kuliah.kode_mk',
                        'mata_kuliah.nama_mk',
                        'mata_kuliah.sks',
                        'mata_kuliah.semester',
                        'mata_kuliah.kode_prodi',
                        'mata_kuliah.kode_kurikulum',
                        'prodi.nama_prodi',
                        'kurikulum.nama_kurikulum',
                    )
                    ->where('mata_kuliah.kode_prodi', 'like', '%' . session()->get('prodi') . '%')
                    ->where('mata_kuliah.kode_kurikulum', 'like', '%' . session()->get('kurikulum') . '%') // filter berdasarkan session kurikulum
                    ->orderBy('mata_kuliah.semester')
                    ->orderBy('mata_kuliah.kode_mk')
                    ->get();

            return DataTables::of($mk)
                ->addColumn('action', function ($mk) {

                    return '
                        <div class="input-group-text" style="background: unset; border:unset;padding: unset;">
                            <button data-id="' . $mk->id_mk . '"data-label="edit"  type="button" class="edit btn btn-sm btn-success py-0 font-size-11">Edit</button>
                            <button data-id="' . $mk->id_mk . '" data-nama="' . $mk->kode_mk . ' - ' . $mk->nama_mk . '"  type="button" class="hps mx-1 btn btn-sm btn-danger py-0 font-size-11">Hapus</button>
                        </div>
                        ';
                })->make(true);

        }
        else {

            $mk  = DB::table('mata_kuliah')
                    ->join('prodi', 'mata_kuliah.kode_prodi',  '=', 'prodi.kode_prodi')
                    ->join('kurikulum', function($join) {
                        $join->on('mata_kuliah.kode_prodi', '=', 'kurikulum.kode_prodi')
                            ->on('mata_kuliah.kode_kurikulum', '=', 'kurikulum.kode_kurikulum');
                    })
                    ->select(
                        'mata_kuliah.id as id_mk',
                        'mata_kuliah.kode_mk',
                        'mata_kuliah.nama_mk',
                        'mata_kuliah.sks',
                        'mata_kuliah.semester',
                        'mata_kuliah.kode_prodi',
                        'mata_kuliah.kode_kurikulum',
                        'prodi.nama_prodi',
                        'kurikulum.nama_kurikulum',
                    )
                    ->orderBy('mata_kuliah.semester')
                    ->orderBy('mata_kuliah.kode_mk')
                    ->get();


            return DataTables::of($mk)
                ->addColumn('action', function ($mk) {

                    return '
                        <div class="input-group-text" style="background: unset; border:unset;padding: unset;">
                            <button data-id="' . $mk->id_mk . '" data-label="edit"  type="button" class="edit btn btn-sm btn-success py-0 font-size-11">Edit</button>
                            <button data-id="' . $mk->id_mk . '" data-nama="' . $mk->kode_mk . ' - ' . $mk->nama_mk . '" data-label="hps"  type="button" class="hps mx-1 btn btn-sm btn-danger py-0 font-size-11">Hapus</button>
                        </div>
                        ';

                })->make(true);
        }


    }

    public function filter(Request $request)
    {
        if(session()->has('filter')){
            session()->forget('prodi');
            session()->forget('kurikulum');
            session()->forget('filter');
        }

        [$kodeProdi, $kodeKurikulum] = explode('|', $request->filter . '|');

        session()->put([
            'prodi' => $kodeProdi,
            'kurikulum' => $kodeKurikulum,
            'filter'    => $request->filter,
        ]);

        // dd(session()->get('filter'));
            return back()->withInput($request->all());

    }

    public function create(Request $request)
    {
        $rules = [
            'kode_mk' => 'required|min:3|max:20|unique:mata_kuliah,kode_mk',
            'nama' => 'required',
            'sks' => 'required',
            'semester' => 'required',
            'prodi' => 'required',
            'kurikulum' => 'required',
        ];

        $validator =  validator($request->all(), $rules);
        if ($validator->fails()) {
            return back()
                ->with('addMk', 'Data Tidak Valid!')
                ->withErrors($validator)
                ->withInput();

        }

        $data = DB::table('mata_kuliah')->insert([

            'kode_mk' => $request['kode_mk'],
            'nama_mk' => $request['nama'],
            'sks' => $request['sks'],
            'semester' => $request['semester'],
            'kode_prodi' => $request['prodi'],
            'kode_kurikulum' => $request['kurikulum'],
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),

        ]);

        if ($data) {
            return redirect('/app/matakuliah')->with('success', 'Data berhasil disimpan! ');
        }

        return back()->with('info', 'Data Gagal Disimpan! ');
    }

    public function edit($id)
    {
        $cari = DB::table('mata_kuliah')
                ->where('id', $id)
                ->first();
        return $cari;
    }

    public function update(Request $request, $id)
    {
        $rules = [
            'kode_mk' => 'required|min:3|max:20',
            'nama' => 'required',
            'sks' => 'required',
            'semester' => 'required',
            'prodi' => 'required',
            'kurikulum' => 'required',
        ];

        $validator =  validator($request->all(), $rules);
        if ($validator->fails()) {
            return back()
                ->with('warning', 'Data Tidak Valid!')
                ->with('editMk', 'Data Tidak Valid!')
                ->withErrors($validator)
                ->withInput();
        }


        $data = DB::table('mata_kuliah')->where('id', $id)->update([
            'kode_mk' => $request['kode_mk'],
            'nama_mk' => $request['nama'],
            'sks' => $request['sks'],
            'semester' => $request['semester'],
            'kode_prodi' => $request['prodi'],
            'kode_kurikulum' => $request['kurikulum'],
        ]);

        if ($data) {
            return back()->with('success', 'Data berhasil diupdate! ');
        }


        return back()->with('info', 'Data Gagal Dimuat! ');
    }

    public function delete($id)
    {
        $hps = DB::table('mata_kuliah')->where('id', $id)->delete();

        if ($hps) {
            return back()->with('success', 'Data berhasil dihapus! ');
        }
        dd($id);
        // return back()->with('info', 'Data Gagal Dimuat! ');
    }

    public function import(Request $request)
    {

        $this->validate($request, [
               'file' => 'required|mimes:xls,xlsx'
           ]);

       if ($request->hasFile('file')) {

           $import = new ImportMakul;

           $import->import($request->file('file'));

           if($import->failures()->isNotEmpty())
           {
                // dd($import->failures());
               return back()->withFailures($import->failures());
           } else {
                // return back()->with('success', 'Data berhasil diimport! ');
                return redirect()->back()->with('success', 'Imported Successfully');
           }

       }
       return back()->with('error', 'File tidak ditemukan.');
    }

    public function export()
    {

        if (session()->get('prodi') != ''){

            $data  = DB::table('mata_kuliah')
                    ->where('kode_prodi', 'like', '%' . session()->get('prodi') . '%')
                    ->orderByDesc('updated_at')
                    ->orderBy('updated_at')
                    ->get();
        }else{

            $data  = DB::table('mata_kuliah')
                    ->orderByDesc('updated_at')
                    ->orderBy('updated_at')
                    ->get();
        }

            $spreadsheet = new Spreadsheet();


            $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A1','No')
                        ->setCellValue('B1','Kode Kurikulum')
                        ->setCellValue('C1','Kode Prodi')
                        ->setCellValue('D1','Kode Mata Kuliah')
                        ->setCellValue('E1','Mata Kuliah')
                        ->setCellValue('F1','SKS')
                        ->setCellValue('G1','Semester');

            $baris=2;
            $no=1;

            foreach($data as $p){
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A'.$baris, $no)
                    ->setCellValue('B'.$baris, $p->kode_kurikulum)
                    ->setCellValue('C'.$baris, $p->kode_prodi)
                    ->setCellValue('D'.$baris, $p->kode_mk)
                    ->setCellValue('E'.$baris, $p->nama_mk)
                    ->setCellValue('F'.$baris, $p->sks)
                    ->setCellValue('G'.$baris, $p->semester);
                $no++;
                $baris++;
            }


            $writer = new Xls($spreadsheet);
            $filename = 'Export Data Mata Kuliah-'.date('d-m-Y.His'); // set filename for excel file to be exported

            header('Content-Type: application/vnd.ms-excel'); // generate excel file
            header('Content-Disposition: attachment;filename="'. $filename .'.xls"');
            header('Cache-Control: max-age=0');

            $writer->save('php://output');	// download file

        return redirect()->back()->with('success', 'Exported Successfully');

    }
}
