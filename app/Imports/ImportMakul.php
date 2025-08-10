<?php

namespace App\Imports;

use App\Models\Makul;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Validators\Failure;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class ImportMakul implements ToModel, WithHeadingRow, WithValidation, SkipsOnError, SkipsOnFailure
{
    use Importable, SkipsErrors, SkipsFailures;

    public function model(array $row)
    {
        return new Makul([
            'kode_mk' => $row['kode_mk'],
            'nama_mk' => $row['mata_kuliah'],
            'sks' => $row['sks'],
            'semester' => $row['semester'],
            'kode_prodi' => $row['kode_prodi'],
            'kode_kurikulum' => $row['kode_kurikulum'],
        ]);

    }

    public function rules(): array
    {
        return [
            '*.kode_mk'     => ['required',Rule::unique('mata_kuliah', 'kode_mk')], // Table name, field in your db
            '*.mata_kuliah' => 'required',
            '*.sks'         => 'required',
            '*.semester'    => 'required',
            '*.kode_prodi'    => 'required',
            '*.kode_kurikulum'    => 'required',
        ];
    }

}
