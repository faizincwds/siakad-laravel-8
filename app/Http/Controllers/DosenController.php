<?php

namespace App\Http\Controllers;

use App\Imports\ImportDosen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use Yajra\DataTables\Facades\DataTables;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

class DosenController extends Controller
{
    public function index()
    {

        $title  = 'Data Dosen';
        $app    = DB::table('setting_app')->first();
        $user   = Auth::user();
        $prodi  = DB::table('prodi')->get();

        return view('app.dosen.view', compact(['app', 'title', 'user', 'prodi']));
    }

    public function json()
    {

            $dosen  = DB::table('dosen')
            ->join('prodi', 'prodi.kd_prodi', '=', 'dosen.kd_prodi')
            ->orderBy('dosen.kd_prodi')
            ->orderBy('created_at')
            ->get();

            return DataTables::of($dosen)
                ->addColumn('action', function ($dosen) {

                    return '
                        <div class="input-group-text" style="background: unset; border:unset;padding: unset;">
                            <button data-id="' . $dosen->id_dosen . '" data-label="edit"  type="button" class="edit btn btn-sm btn-success py-0 font-size-11">Edit</button>
                            <button data-id="' . $dosen->id_dosen . '" data-nama="' . $dosen->nidn . ' - ' . $dosen->nama_dosen . '" data-label="hps"  type="button" class="hps mx-1 btn btn-sm btn-danger py-0 font-size-11">Hapus</button>
                        </div>
                        ';


                })->make(true);


    }

    public function edit($id)
    {
        $cari = DB::table('dosen')
                ->where('id_dosen', $id)
                ->first();
        return $cari;
    }

    public function create(Request $request)
    {
        $rules = [
            'nidn' => 'required|min:3|unique:dosen,nidn',
            'nama' => 'required|min:3',
            'jenisKelamin' => 'required',
            'jabatan' => 'required',
            'prodi' => 'required',
            'statusDosen' => 'required',
        ];

        $validator =  validator($request->all(), $rules);
        if ($validator->fails()) {
            return back()
                ->with('addDosen', 'Data Tidak Valid!')
                ->withErrors($validator)
                ->withInput();
        }
        $request->validate([

        ]);

        $data = DB::table('dosen')->insert([

            'nidn' => $request['nidn'],
            'nama_dosen' => $request['nama'],
            'jenis_kelamin' => $request['jenisKelamin'],
            'jabatan' => $request['jabatan'],
            'kd_prodi' => $request['prodi'],
            'status_dosen' => $request['statusDosen'],
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),

        ]);

        if ($data) {
            return back()->with('success', 'Data berhasil disimpan! ');
        }

        return back()->with('info', 'Data Gagal Dimuat! ');
    }

    public function import(Request $request){

        $this->validate($request, [
               'file' => 'required|mimes:xls,xlsx'
           ]);

       if ($request->hasFile('file')) {

           $import = new ImportDosen;

           $import->import($request->file('file'));

           if($import->failures()->isNotEmpty())
           {
                // dd($import->failures());
               return back()->withFailures($import->failures());
           }

           return redirect()->back()->with('success', 'Imported Successfully');
       }

   }

    public function update(Request $request, $id)
    {
        // dd($request->all());
        $request->validate([

        ]);
        $rules = [
            'nidn' => 'required|min:3',
            'nama' => 'required|min:3',
            'jenisKelamin' => 'required',
            'jabatan' => 'required',
            'prodi' => 'required',
            'statusDosen' => 'required',
        ];

        $validator =  validator($request->all(), $rules);
        if ($validator->fails()) {
            return back()
                ->with('warning', 'Data Tidak Valid!')
                ->with('editDosen', 'Data Tidak Valid!')
                ->withErrors($validator)
                ->withInput();
        }


        $data = DB::table('dosen')->where('id_dosen', $id)->update([
            'nidn' => $request['nidn'],
            'nama_dosen' => $request['nama'],
            'jenis_kelamin' => $request['jenisKelamin'],
            'jabatan' => $request['jabatan'],
            'kd_prodi' => $request['prodi'],
            'status_dosen' => $request['statusDosen'],
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        if ($data) {
            return back()->with('success', 'Data berhasil diupdate! ');
        }


        return back()->with('info', 'Data Gagal Dimuat');
    }

    public function delete($id)
    {
        $hps = DB::table('dosen')->where('id_dosen', $id)->delete();

        if ($hps) {
            return back()->with('success', 'Data berhasil dihapus! ');
        }

        return back()->with('info', 'Data Gagal Dimuat');
    }

    public function export()
    {
            $data  = DB::table('dosen')
                    ->orderByDesc('updated_at')
                    ->orderBy('updated_at')
                    ->get();


            $spreadsheet = new Spreadsheet();


            $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A1','No')
                        ->setCellValue('B1','NIDN')
                        ->setCellValue('C1','Nama Dosen')
                        ->setCellValue('D1','Jenis Kelamin')
                        ->setCellValue('E1','Jabatan')
                        ->setCellValue('F1','Kode Prodi')
                        ->setCellValue('G1','Status Dosen');

            $baris=2;
            $no=1;

            foreach($data as $p){
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A'.$baris, $no)
                    ->setCellValue('B'.$baris, $p->nidn)
                    ->setCellValue('C'.$baris, $p->nama_dosen)
                    ->setCellValue('D'.$baris, $p->jenis_kelamin)
                    ->setCellValue('E'.$baris, $p->jabatan)
                    ->setCellValue('F'.$baris, $p->kd_prodi)
                    ->setCellValue('G'.$baris, $p->status_dosen);
                $no++;
                $baris++;
            }


            $writer = new Xls($spreadsheet);
            $filename = 'Export Data Dosen.'.date('d-m-Y_His'); // set filename for excel file to be exported

            header('Content-Type: application/vnd.ms-excel'); // generate excel file
            header('Content-Disposition: attachment;filename="'. $filename .'.xls"');
            header('Cache-Control: max-age=0');

            $writer->save('php://output');	// download file

        return redirect()->back()->with('success', 'Exported Xls Successfully');

    }

}
