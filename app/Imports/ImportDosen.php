<?php

namespace App\Imports;

use App\Models\Dosen;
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

class ImportDosen implements ToModel, WithHeadingRow, WithValidation, SkipsOnError, SkipsOnFailure
{
    use Importable, SkipsErrors, SkipsFailures;
    
    public function model(array $row)
    {
        return new Dosen([
            'nidn'          => $row['nidn'],
            'nama_dosen'    => $row['nama_dosen'],
            'jenis_kelamin' => $row['jenis_kelamin'],
            'jabatan'       => $row['jabatan'],
            'kd_prodi'      => $row['kode_prodi'],
            'status_dosen'  => $row['status_dosen'],
        ]);
    
    }

    public function rules(): array
    {
        return [
            '*.nidn'     => ['required',Rule::unique('dosen', 'nidn')],
            '*.nama_dosen' => 'required',
            '*.jenis_kelamin' => 'required',
            '*.jabatan'    => 'required',
            '*.status_dosen'  => 'required',
            '*.kode_prodi'  => Rule::exists('prodi','kd_prodi')
        ];
    }

    
}

