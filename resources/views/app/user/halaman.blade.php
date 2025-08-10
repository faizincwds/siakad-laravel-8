@extends('layouts.app')

@section('title')
    
    <link href="../../assets/web/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
@endsection

@section('container')
   
    @if (auth()->user()->role == 1)
        @include('layouts.model.admin') 

            @yield('container')
                <div class="row border mb-4 bg-white font-size-11">

                    <div class="card">
                        <!-- Nav tabs -->
                        <ul id="myTab" class="nav nav-tabs nav-tabs-custom nav-justified" role="tablist">
                            <li class="nav-item">
                                <a href="#tampilan" class="nav-link active" data-bs-toggle="tab" role="tab">
                                    <i class="bx bx-user-circle font-size-20"></i>
                                    <span class="d-sm-block">Tampilan Home Page </span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#hukum" class="nav-link" data-bs-toggle="tab" role="tab">
                                    <i class="bx bx-clipboard font-size-20"></i>
                                    <span class="d-sm-block">Tampilan Dasar Hukum</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#panduan" class="nav-link" data-bs-toggle="tab" role="tab">
                                    <i class="bx bx-clipboard font-size-20"></i>
                                    <span class="d-sm-block">Buku Panduan</span>
                                </a>
                            </li>
                            {{-- <li class="nav-item">
                                <a href="#bidang" class="nav-link" data-bs-toggle="tab" role="tab">
                                    <i class="bx bx-mail-send font-size-20"></i>
                                    <span class="d-sm-block">Tampilan Bidang Kegiatan</span>
                                </a>
                            </li> --}}
                        </ul>
                        <!-- Tab content -->
                        <div class="tab-content p-4">

                            <div class="tab-pane active" id="tampilan" role="tabpanel">

                                    <div class="table-responsive">
                                        @if( $bagian == null )
                                        <button type="button" class="btn btn-sm btn-success font-size-11 mb-2 waves-effect waves-light" data-bs-toggle="modal" data-bs-target=".modal-tampilan"><i class="mdi mdi-pencil"></i> Tambah Data</button>
                                        @endif
                                        <table class="table align-middle table-hover mb-0">
                                            <thead>
                                                <tr>
                                                    <th>Judul</th>
                                                    <th>Deskripsi</th>
                                                    <th>Gambar</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            @if( $bagian AND $bagian != null )
                                            <tbody>
                                                <tr>
                                                    <td>
                                                        {{ \Illuminate\Support\Str::limit(strip_tags($bagian->judul), 30) }}
                                                    </td>
                                                    <td>
                                                        {{ \Illuminate\Support\Str::limit(strip_tags($bagian->deskripsi), 50) }}
                                                    </td>
                                                    <td>
                                                        @if ($bagian->gambar)
                                                        <a href="../../storage/images/web/{{ $bagian->gambar ?? ''}}" target="_blank">lihat</a>
                                                        @else
                                                        -
                                                        @endif
                                                    </td>
                                                    <td>
                                                        
                                                        <div class="input-group-text" style="background: unset; border:unset;padding: unset;">
                                                            <button type="button" data-bs-toggle="modal" data-bs-target=".modal-home-edit" class="btn btn-sm btn-info py-0 font-size-11">Edit</button>
                                                            <a href="/app/web/{{ encrypt($bagian->id ?? '') }}/del" class="mx-1 btn btn-sm btn-danger py-0 font-size-11">Hapus</a> 
                                                        </div>
                                                    </td>
                                                </tr>
                                                <div class="modal fade modal-home-edit" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <span class="modal-title">Edit Bagian 1 | Home</span>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                    <form class="font-size-11" action="/app/web/{{ $bagian->id ?? '' }}/update" method="POST" enctype="multipart/form-data">
                                                                        @csrf

                                                                        <div class="mb-1">
                                                                            <label class="form-label mb-1" for="judul">Judul</label>
                                                                            <input type="text" class="font-size-11 form-control form-control-sm @error('judul') is-invalid @enderror" value="{{ $bagian->judul ?? '' }}" name="judul" required>
                                                                            @error('judul') 
                                                                                <div class="invalid-feedback">
                                                                                    {{ $message }}
                                                                                </div>
                                                                            @enderror
                                                                        </div>
                                                                        <div class="mb-1">
                                                                            <label class="form-label mb-1" for="deskripsi">Deskripsi</label>
                                                                            <textarea class="font-size-11 form-control form-control-sm @error('deskripsi') is-invalid @enderror" name="deskripsi" required>{{ $bagian->deskripsi }}</textarea>
                                                                            @error('deskripsi') 
                                                                                <div class="invalid-feedback">
                                                                                    {{ $message }}
                                                                                </div>
                                                                            @enderror
                                                                        </div>
                                                                        <div class="mb-1">
                                                                            <label class="form-label mb-1" for="icons">Gambar</label>
                                                                            <input type="file" class="form-control form-control-sm @error('icons') is-invalid @enderror" name="icons">
                                                                            @error('icons') 
                                                                                <div class="invalid-feedback">
                                                                                    {{ $message }}
                                                                                </div>
                                                                            @enderror
                                                                        </div>
                                                                        <div class="text-center mt-3">
                                                                            <button type="submit" name="tombol" value="home" class="btn btn-success waves-effect waves-light font-size-11">Update</button>
                                                                        </div>
                                                                    </form>               
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </tbody>
                                            @endif
                                        </table>
                                    </div>
                            </div>
                            <div class="tab-pane " id="hukum" role="tabpanel">
                                    <div class="table-responsive">
                                        {{-- <p class="bold font-size-11">Dasar Hukum</p> --}}
                                        <button type="button" class="btn btn-sm btn-success font-size-11 mb-2 waves-effect waves-light" data-bs-toggle="modal" data-bs-target=".modal-hukum"><i class="mdi mdi-pencil"></i> Tambah Data</button>
                                        <table class="table align-middle table-hover mb-0">
                                            <thead>
                                                <tr>
                                                    <th>Judul</th>
                                                    <th>Deskripsi</th>
                                                    <th>Gambar</th>
                                                    <th>File</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ( $hukum as $row )
                                                <tr>
                                                    <td>
                                                        {{ \Illuminate\Support\Str::limit(strip_tags($row->judul), 30) }}
                                                    </td>
                                                    <td>
                                                        {{ \Illuminate\Support\Str::limit(strip_tags($row->deskripsi), 50) }}
                                                    </td>
                                                    <td>
                                                    <i class="{{ $row->gambar }} font-size-20" style="color:#111"></i>
                                                    </td>
                                                    <td>
                                                        @if ($row->file)
                                                        <a href="../../storage/images/web/{{ $row->file ?? ''}}" target="_blank">Unduh</a>
                                                        @else
                                                        -
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="input-group-text" style="background: unset; border:unset;padding: unset;">
                                                            <button type="button" data-bs-toggle="modal" data-bs-target=".modal-hukum-edit{{ $row->id }}" class="btn btn-sm btn-info py-0 font-size-11">Edit</button>
                                                            <a href="/app/web/{{ encrypt($row->id ?? '') }}/del" class="mx-1 btn btn-sm btn-danger py-0 font-size-11">Hapus</a> 
                                                        </div>
                                                    </td>
                                                </tr>
                                                <div class="modal fade modal-hukum-edit{{ $row->id }}" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <span class="modal-title">Edit Dasar Hukum</span>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                    <form class="font-size-11" action="/app/web/{{ $row->id }}/update" method="POST" enctype="multipart/form-data">
                                                                        @csrf

                                                                        <div class="mb-1">
                                                                            <label class="form-label mb-1" for="judul">Judul</label>
                                                                            <input type="text" class="font-size-11 form-control form-control-sm @error('judul') is-invalid @enderror" value="{{ $row->judul }}" name="judul" required>
                                                                            @error('judul') 
                                                                                <div class="invalid-feedback">
                                                                                    {{ $message }}
                                                                                </div>
                                                                            @enderror
                                                                        </div>
                                                                        <div class="mb-1">
                                                                            <label class="form-label mb-1" for="deskripsi">Deskripsi</label>
                                                                            <textarea class="font-size-11 form-control form-control-sm @error('deskripsi') is-invalid @enderror" name="deskripsi" required>{{ $row->deskripsi }}</textarea>
                                                                            @error('deskripsi') 
                                                                                <div class="invalid-feedback">
                                                                                    {{ $message }}
                                                                                </div>
                                                                            @enderror
                                                                        </div>
                                                                        <div class="mb-1">
                                                                            <label class="form-label mb-1" for="icons">Icons <a href="https://icons.getbootstrap.com/" target="_blank">(Bootstrap-Icons)</a></label>
                                                                            <input type="text" class="form-control form-control-sm @error('icons') is-invalid @enderror" value="{{ $row->gambar }}" name="icons">
                                                                            <span class="small"> Contoh: bi bi-activity</span>
                                                                            @error('icons') 
                                                                                <div class="invalid-feedback">
                                                                                    {{ $message }}
                                                                                </div>
                                                                            @enderror
                                                                        </div>
                                                                        <div class="mb-1">
                                                                            <label class="form-label mb-1" for="file_pdf">File PDF</label>
                                                                            <input type="file" class="form-control form-control-sm @error('file_pdf') is-invalid @enderror" name="file_pdf">
                                                                            @error('file_pdf') 
                                                                                <div class="invalid-feedback">
                                                                                    {{ $message }}
                                                                                </div>
                                                                            @enderror
                                                                        </div>
                                                                        <div class="text-center mt-3">
                                                                            <button type="submit" name="tombol" value="hukum" class="btn btn-success waves-effect waves-light font-size-11">Update</button>
                                                                        </div>
                                                                    </form>               
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                            </div>
                            <div class="tab-pane " id="panduan" role="tabpanel">
                                    <div class="table-responsive">
                                        @if( $panduan == null )
                                        <button type="button" class="btn btn-sm btn-success font-size-11 mb-2 waves-effect waves-light" data-bs-toggle="modal" data-bs-target=".modal-panduan"><i class="mdi mdi-pencil"></i> Tambah Data</button>
                                        @endif
                                        <table class="table align-middle table-hover mb-0">
                                            <thead>
                                                <tr>
                                                    <th>Judul</th>
                                                    <th>Deskripsi</th>
                                                    <th>Gambar</th>
                                                    <th>File</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            @if( $panduan AND $panduan != null )
                                            <tbody>
                                                <tr>
                                                    <td>
                                                        {{ \Illuminate\Support\Str::limit(strip_tags($panduan->judul), 30) }}
                                                    </td>
                                                    <td>
                                                        {{ \Illuminate\Support\Str::limit(strip_tags($panduan->deskripsi), 50) }}
                                                    </td>
                                                    <td>
                                                    <i class="{{ $panduan->gambar }} font-size-20" style="color:#111"></i>
                                                    </td>
                                                    <td>
                                                        @if ($panduan->file)
                                                        <a href="../../storage/images/web/{{ $panduan->file ?? ''}}" target="_blank">Unduh</a>
                                                        @else
                                                        -
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="input-group-text" style="background: unset; border:unset;padding: unset;">
                                                            <button type="button" data-bs-toggle="modal" data-bs-target=".modal-panduan-edit{{ $panduan->id }}" class="btn btn-sm btn-info py-0 font-size-11">Edit</button>
                                                            <a href="/app/web/{{ encrypt($panduan->id ?? '') }}/del" class="mx-1 btn btn-sm btn-danger py-0 font-size-11">Hapus</a> 
                                                        </div>
                                                    </td>
                                                </tr>
                                                <div class="modal fade modal-panduan-edit{{ $panduan->id }}" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <span class="modal-title">Edit Buku Panduan </span>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                    <form class="font-size-11" action="/app/web/{{ $panduan->id }}/update" method="POST" enctype="multipart/form-data">
                                                                        @csrf

                                                                        <div class="mb-1">
                                                                            <label class="form-label mb-1" for="judul">Judul</label>
                                                                            <input type="text" class="font-size-11 form-control form-control-sm @error('judul') is-invalid @enderror" value="{{ $panduan->judul }}" name="judul" required>
                                                                            @error('judul') 
                                                                                <div class="invalid-feedback">
                                                                                    {{ $message }}
                                                                                </div>
                                                                            @enderror
                                                                        </div>
                                                                        <div class="mb-1">
                                                                            <label class="form-label mb-1" for="deskripsi">Deskripsi</label>
                                                                            <textarea class="font-size-11 form-control form-control-sm @error('deskripsi') is-invalid @enderror" name="deskripsi" required>{{ $panduan->deskripsi }}</textarea>
                                                                            @error('deskripsi') 
                                                                                <div class="invalid-feedback">
                                                                                    {{ $message }}
                                                                                </div>
                                                                            @enderror
                                                                        </div>
                                                                        <div class="mb-1">
                                                                            <label class="form-label mb-1" for="icons">Icons <a href="https://icons.getbootstrap.com/" target="_blank">(Bootstrap-Icons)</a></label>
                                                                            <input type="text" class="form-control form-control-sm @error('icons') is-invalid @enderror" value="{{ $panduan->gambar }}" name="icons">
                                                                            <span class="small"> Contoh: bi bi-activity</span>
                                                                            @error('icons') 
                                                                                <div class="invalid-feedback">
                                                                                    {{ $message }}
                                                                                </div>
                                                                            @enderror
                                                                        </div>
                                                                        <div class="mb-1">
                                                                            <label class="form-label mb-1" for="file_pdf">File PDF</label>
                                                                            <input type="file" class="form-control form-control-sm @error('file_pdf') is-invalid @enderror" name="file_pdf">
                                                                            @error('file_pdf') 
                                                                                <div class="invalid-feedback">
                                                                                    {{ $message }}
                                                                                </div>
                                                                            @enderror
                                                                        </div>
                                                                        <div class="text-center mt-3">
                                                                            <button type="submit" name="tombol" value="panduan" class="btn btn-success waves-effect waves-light font-size-11">Update</button>
                                                                        </div>
                                                                    </form>               
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </tbody>
                                            @endif

                                        </table>
                                        {{-- <p class="mt-4 small">Catatan: Judul dengan tulisan <u>BUKU PANDUAN</u> akan muncul di halaman utama website!</p> --}}
                                    </div>
                            </div>
                    </div>

                </div>


            <div class="modal fade modal-hukum" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <span class="modal-title">Tambah Dasar Hukum</span>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                                <form class="font-size-11" action="/app/web" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="id" value="2">

                                    <div class="mb-1">
                                        <label class="form-label mb-1" for="judul">Judul</label>
                                        <input type="text" class="font-size-11 form-control form-control-sm @error('judul') is-invalid @enderror" value="{{ old('judul') }}" name="judul" required >
                                        @error('judul') 
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="mb-1">
                                        <label class="form-label mb-1" for="deskripsi">Deskripsi</label>
                                        <textarea class="font-size-11 form-control form-control-sm @error('deskripsi') is-invalid @enderror" name="deskripsi" required>{{ old('deskripsi') }}</textarea>
                                        @error('deskripsi') 
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="mb-1">
                                        <label class="form-label mb-1" for="icons">Icons <a href="https://icons.getbootstrap.com/" target="_blank">(Bootstrap-Icons)</a></label>
                                        <input type="text" class="form-control form-control-sm @error('icons') is-invalid @enderror" value="{{ old('icons') }}" name="icons">
                                        <span class="small"> Contoh: bi bi-activity</span>
                                        @error('icons') 
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="mb-1">
                                        <label class="form-label mb-1" for="file_pdf">File PDF</label>
                                        <input type="file" class="form-control form-control-sm @error('file_pdf') is-invalid @enderror" name="file_pdf" value="{{ old('file_pdf') }}" >
                                        @error('file_pdf') 
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="text-center mt-3">
                                        <button type="submit" name="tombol" value="hukum" class="btn btn-success waves-effect waves-light font-size-11">Simpan</button>
                                    </div>
                                </form>               
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade modal-panduan" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <span class="modal-title">Tambah Panduan</span>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                                <form class="font-size-11" action="/app/web" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="id" value="3">

                                    <div class="mb-1">
                                        <label class="form-label mb-1" for="judul">Judul</label>
                                        <input type="text" class="font-size-11 form-control form-control-sm @error('judul') is-invalid @enderror" value="{{ old('judul') }}" name="judul" required>
                                        @error('judul') 
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="mb-1">
                                        <label class="form-label mb-1" for="deskripsi">Deskripsi</label>
                                        <textarea class="font-size-11 form-control form-control-sm @error('deskripsi') is-invalid @enderror" name="deskripsi" required>{{ old('deskripsi') }}</textarea>
                                        @error('deskripsi') 
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="mb-1">
                                        <label class="form-label mb-1" for="icons">Icons <a href="https://icons.getbootstrap.com/" target="_blank">(Bootstrap-Icons)</a></label>
                                        <input type="text" class="form-control form-control-sm @error('icons') is-invalid @enderror" value="{{ old('icons') }}" name="icons">
                                        <span class="small"> Contoh: bi bi-activity</span>
                                        @error('icons') 
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="mb-1">
                                        <label class="form-label mb-1" for="file_pdf">File PDF</label>
                                        <input type="file" class="form-control form-control-sm @error('file_pdf') is-invalid @enderror" name="file_pdf" value="{{ old('file_pdf') }}" >
                                        @error('file_pdf') 
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="text-center mt-3">
                                        <button type="submit" name="tombol" value="panduan" class="btn btn-success waves-effect waves-light font-size-11">Simpan</button>
                                    </div>
                                </form>               
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade modal-tampilan" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <span class="modal-title">Buat Home Page</span>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                                <form class="font-size-11" action="/app/web/" method="POST" enctype="multipart/form-data">
                                    @csrf

                                    <div class="mb-1">
                                        <label class="form-label mb-1" for="judul">Judul</label>
                                        <input type="text" class="font-size-11 form-control form-control-sm @error('judul') is-invalid @enderror" value="{{ old('judul') }}" name="judul" required>
                                        @error('judul') 
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="mb-1">
                                        <label class="form-label mb-1" for="deskripsi">Deskripsi</label>
                                        <textarea class="font-size-11 form-control form-control-sm @error('deskripsi') is-invalid @enderror" name="deskripsi" required>{{ old('deskripsi') }}</textarea>
                                        @error('deskripsi') 
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="mb-1">
                                        <label class="form-label mb-1" for="icons">Gambar</label>
                                        <input type="file" class="form-control form-control-sm @error('icons') is-invalid @enderror" value="{{ old('icons') }}" name="icons">
                                        @error('icons') 
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="text-center mt-3">
                                        <button type="submit" name="tombol" value="tampilan" class="btn btn-success waves-effect waves-light font-size-11">Simpan</button>
                                    </div>
                                </form>               
                        </div>
                    </div>
                </div>
            </div>
            



    @endif

@endsection

@section('js')
    <script>

        $(document).ready(function() {
            if (location.hash) {
                $("a[href='" + location.hash + "']").tab("show");
            }
            $(document.body).on("click", "a[data-bs-toggle='tab']", function(event) {
                location.hash = this.getAttribute("href");
            });
        });
        $(window).on("popstate", function() {
            var anchor = location.hash || $("a[data-bs-toggle='tab']").first().attr("href");
            $("a[href='" + anchor + "']").tab("show");
        });

    </script>

@endsection
