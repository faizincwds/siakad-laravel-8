@extends('layouts.auth.app')

@section('wrapper')
    <div class="card-box px-4">

        @if(!empty($app->fav_app))
            <div class="text-center mt-4">
                <a href="/"><img src="../storage/images/logo/{{ $app->fav_app ?? '' }}" height="100" alt="{{ $app->nama_app ?? '' }}"></a>
            </div>
        @endif

        <h1 class="font-size-16 mt-3 text-center my-0"> {{ $app->nama_app ?? '' }} </h1>
        <p class="font-size-14 text-center bold "> Sistem Informasi Akademik </p>
        <p class="font-size-18 text-center" style="line-height: 1.5em;"> Silahkan Login </p>

        <form class="font-size-12" action="/" method="post">
            @csrf 
            
            @if (session()->has('success'))
                <div class="alert alert-success alert-dismissible fade show mt-4 small" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session()->has('loginError'))
                <div class="alert alert-danger alert-dismissible fade show mt-4 small" role="alert">
                    {{ session('loginError') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            
            @if (session()->has('verify'))
                <div class="alert alert-danger alert-dismissible fade show mt-4 small" role="alert">
                    {{ session('verify') }} <a href="/resend"> Kirim ulang?</a>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
                            
            <div class="mb-2 form-group">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text fm-login" >
                            <span class="mdi mdi-account"></span>
                        </span>                    
                    </div>
                    <input type="text" class="form-control fm-login font-size-12 @error('username') is-invalid @enderror" id="username" name="username" placeholder="Username" required  value="{{ old('username') }}" >
                    @error('username')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>

            
            <div class="mb-2 form-group">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text fm-login" >
                            <span class="mdi mdi-lock"></span>
                        </span>                    
                    </div>
                    <input type="password" class="form-control fm-login font-size-12 @error('password') is-invalid @enderror" id="password" name="password" placeholder="Password" required >
                    @error('password')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <button class="btn fm-login btn-success w-md waves-effect waves-light form-control" type="submit" >Login</button>
            </div>

        </form>

        <div class="mt-2 font-size-12  text-center">
            @if(!empty($app->notifikasi))
                @if($app->notifikasi == 'on')
                <p><a href="/auth/lupa-password" class="text-success">
                        <i class="mdi mdi-lock"></i> Lupa password?</a> <br></p>
                @endif
            @endif
            {{-- Belum punya akun? <a href="/register" class="fw-medium text-success"> Buat Disini </a> </p> --}}
            
        </div>

    </div>

    
@endsection
