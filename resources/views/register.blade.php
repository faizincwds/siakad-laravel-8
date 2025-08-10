@extends('layouts.web')

@section('title')

    <link href="../../assets/css/icons.min.css" rel="stylesheet" type="text/css">

@endsection

@section('content')

    <main id="main">

        <section id="services" class="services sections-bg-gray" style="background-image: url('assets/web/img/bg.jpg');">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="card p-4">
                        <div class="section-header mt-4" style="padding-bottom:20px;">
                            <h2 style="font-size:14pt;">Formulir Pendaftaran</h2>
                            <p class="mb-4" style="color:#111;">Silahkan isi form dibawah untuk membuat akun login!</p>
                            <hr>
                            @if (session()->has('danger'))
                                <div class="alert alert-danger alert-dismissible fade show mt-4 small" role="alert">
                                    {{ session('danger') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif
                        </div>
                            <form class="row font-size-11 mt-1 mb-4" action="/register" method="POST">
                                @csrf

                                <h5 class="form-label font-size-14 mb-1">Identitas Badan Usaha</h5>

                                <div class="col-md-12 col-lg-4 mb-1">
                                    <label class="form-label mb-1" for="lembaga">Nama Badan Usaha</label>
                                    <input type="text" class="form-control form-control-sm font-size-11 @error('lembaga') is-invalid @enderror" name="lembaga" required value="{{ old('lembaga') }}">
                                    @error('lembaga') 
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="col-md-12 col-lg-4 mb-1">
                                    <label class="form-label mb-1" for="pimpinan">Pimpinan Badan Usaha</label>
                                    <input type="text" class="form-control form-control-sm font-size-11 @error('pimpinan') is-invalid @enderror" name="pimpinan" required value="{{ old('pimpinan') }}">
                                    @error('pimpinan') 
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="col-md-12 col-lg-4 mb-1">
                                    <label class="form-label mb-1" for="tahun_berdiri">Tahun Pendirian</label>
                                    <input type="text" class="form-control form-control-sm font-size-11 @error('tahun_berdiri') is-invalid @enderror" name="tahun_berdiri" maxlength="4" minlength="4"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" required value="{{ old('tahun_berdiri') }}">
                                    @error('tahun_berdiri') 
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-12 col-lg-4 mb-1">
                                    <label class="form-label mb-1" for="jenis">Bentuk Badan Usaha</label>
                                    <select name="jenis" class="form-select form-select-sm font-size-11 @error('jenis') is-invalid @enderror" required>
                                        <option value="">-- Pilihan --</option>
                                        @foreach ( $jnsData as $row )
                                            <option value="{{ $row->nama }}" {{ (old('jenis') === $row->nama ) ? "selected=selected" : "" }} > {{ $row->nama }} </option>
                                        @endforeach
                                    </select>
                                    @error('jenis')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="col-md-12 col-lg-4 mb-1">
                                    <label class="form-label mb-1" for="status">Status Badan Usaha</label>
                                    <select name="status" class="form-select form-select-sm font-size-11 @error('status') is-invalid @enderror" required>
                                        <option value="">-- Pilihan --</option>
                                        @foreach ( $statusData as $row )
                                            <option value="{{ $row->nama }}" {{ (old('status') === $row->nama ) ? 'selected=selected' : '' }} > {{ $row->nama }} </option>
                                        @endforeach
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="col-md-12 col-lg-4 mb-1">
                                    <label class="form-label mb-1" for="skala">Skala Usaha</label>
                                    <select name="skala" class="form-select form-select-sm font-size-11 @error('skala') is-invalid @enderror" required value="{{ old('skala') }}">
                                        <option value="">-- Pilihan --</option>
                                        @foreach ( $sklData as $row )
                                            <option value="{{ $row->nama }}" {{ (old('skala') === $row->nama ) ? 'selected=selected' : '' }} > {{ $row->nama }} </option>
                                        @endforeach
                                    </select>
                                    @error('skala')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-12 col-lg-4 mb-1">
                                    <label class="form-label mb-1" for="telp">Telp. Kantor</label>
                                    <input type="text" class="form-control form-control-sm font-size-11 @error('telp') is-invalid @enderror" name="telp" maxlength="13" minlength="10" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" required value="{{ old('telp') }}">
                                    @error('telp')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="col-md-12 col-lg-4 mb-1">
                                    <label class="form-label mb-1" for="email">Alamat Email Kantor</label>
                                    <input type="email" class="form-control form-control-sm font-size-11 @error('email') is-invalid @enderror" name="email" required value="{{ old('email') }}">
                                    @error('email')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="col-md-12 col-lg-4 mb-1">
                                    <label class="form-label mb-1" for="website">Website</label>
                                    <input type="text" placeholder="Contoh: website.com" class="form-control form-control-sm font-size-11 @error('website') is-invalid @enderror" name="website" value="{{ old('website') }}">
                                    @error('website')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="col-md-12 col-lg-4 mb-1">
                                    <label class="form-label mb-1" for="alamat">Alamat </label>
                                    <input type="text" class="form-control form-control-sm font-size-11 @error('alamat') is-invalid @enderror" name="alamat" required value="{{ old('alamat') }}">
                                    @error('alamat')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="col-md-12 col-lg-4 mb-1">
                                    <label class="form-label mb-1" for="kecamatan">Kecamatan</label>
                                    <input type="text" class="form-control form-control-sm font-size-11 @error('kecamatan') is-invalid @enderror" name="kecamatan" required value="{{ old('kecamatan') }}">
                                    @error('kecamatan')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="col-md-12 col-lg-4 mb-1">
                                    <label class="form-label mb-1" for="kodepos">Kode POS</label>
                                    <input type="text" class="form-control form-control-sm font-size-11 @error('kodepos') is-invalid @enderror" name="kodepos" maxlength="5" minlength="5" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" required value="{{ old('kodepos') }}">
                                    @error('kodepos')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div> 

                                

                                <hr class="mt-4"> <h5 class="form-label font-size-14 mb-1">Akun Login</h5> 

                                <div class="col-sm-12 col-md-4 mb-1">
                                    <label for="nama" class="form-label mb-1">Penanggung Jawab</label>
                                    <input type="text" class="form-control form-control-sm font-size-11 @error('nama') is-invalid @enderror"  name="nama" placeholder="Nama lengkap" required value="{{ old('nama') }}">
                                    @error('nama')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="col-sm-12 col-md-4 mb-1">
                                    <label for="job" class="form-label mb-1">Jabatan</label>
                                    <input type="text" class="form-control form-control-sm font-size-11 @error('job') is-invalid @enderror"  name="job" placeholder="Jabatan" required value="{{ old('job') }}">
                                    @error('job')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="col-sm-12 col-md-4 mb-1">
                                    <label for="nohp" class="form-label mb-1">No. HP/WhatsApp AKTIF</label>
                                    <input type="text" class="form-control form-control-sm font-size-11 @error('nohp') is-invalid @enderror"  name="nohp" placeholder="08xxxxxx" maxlength="13" minlength="10" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" required value="{{ old('nohp') }}">
                                    @error('nohp')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="col-sm-12 col-md-4 mb-1">
                                    <label for="username" class="form-label mb-1">Alamat Email <small><i>(Digunakan saat login)</i></small></label>
                                    <input type="text" class="form-control form-control-sm font-size-11 @error('username') is-invalid @enderror"  name="username" placeholder="Alamat Email" required value="{{ old('username') }}">
                                    @error('username')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="col-sm-12 col-md-4 mb-1">
                                    <label for="password" class="form-label mb-1">Password</label>
                                    <input type="password" class="form-control form-control-sm font-size-11 @error('password') is-invalid @enderror"  name="password" placeholder="Password" required >
                                    @error('password')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="col-sm-12 col-md-4 mb-1">
                                    <label for="confirm_password" class="form-label mb-1">Ulangi Password</label>
                                        <input type="password" class="form-control form-control-sm font-size-11 @error('confirm_password') is-invalid @enderror"  name="confirm_password" placeholder="Ulangi Password" required >
                                        @error('confirm_password')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                </div>


                                <div class="mb-1 text-center">
                                    <button class="btn btn-primary btn-sm w-md waves-effect waves-light" type="submit" style="padding: 5px 30px; margin-top:15px;">Buat Akun</button>
                                </div>

                            </form>
                    </div>
                </div>
            </div>
        </section>


    </main>


@endsection

@section('js')
@endsection
