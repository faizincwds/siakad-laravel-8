@extends('layouts.auth.app')

@section('title')
    <title>{{ $title }} | {{ $app->nama_app }}</title>
@endsection

@section('wrapper')
    <div class="card-box shadow-none p-4" style="background:#f8f8f8">

        @if($app->fav_app)
            <div class="text-center mt-4">
                <a href="/"><img src="../storage/images/logo/{{ $app->fav_app }}" height="72" alt=""></a>
            </div>
        @endif

        <h4 class="font-size-16 mt-5 text-center">Kirim Ulang Verifikasi</h4>
        @if (session()->has('success'))
            <div class="alert alert-success alert-dismissible fade show mt-4 small" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form class="mt-4" action="/sender" method="POST">
            @csrf
            <div class="mb-4" >
                Silahkan isi alamat email yang telah di daftarkan sebelumnya, lalu kami akan mengirimkan link verifikasi ke alamat email Anda.
            </div>

            <div class="mb-2">
                <input type="email" class="form-control font-size-12  @error('email') is-invalid @enderror" value="{{ old('email') }}" name="email" placeholder="Alamat Email" required style="border-radius: unset">
                @error('email') 
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

                <div class="col-12 text-end">
                    <button name="tombol" value="verify" class="btn btn-sm btn-success w-md waves-effect waves-light form-control" type="submit" style="border-radius: unset">Kirim Ulang!</button>
                </div>

        </form>

        <div class="mt-2  text-center">
            <p>Sudah punya akun ? <a href="/auth" class="fw-medium text-success"> Login Disini </a> </p>
        </div>

    </div>
@endsection
