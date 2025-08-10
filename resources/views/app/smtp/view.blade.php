@extends('layouts.app')

@section('title')
@endsection

@section('container')
   
    @if ($user->role == 1)
            @yield('container')
            <div class="row border mb-4 bg-white">
                <div class="col-sm-12 p-4 mb-4 ">
                    <div class="row">
                        <div class="d-inline-block">
                            <span class="bold font-size-16 mb-3">Pengaturan SMTP</span>
                            
                            <div class="float-end d-md-block">
                            <form action="/app/smtp" method="POST">
                            @csrf
                                <input type="hidden" name="id" value="{{ encrypt($app->id) }}">
                                <input type="hidden" name="notifikasi" value="{{ $app->notifikasi == 'on' ? 'off' : 'on' }}">
                                <input type="checkbox" class="form-check form-switch" id="switch"  onchange="this.form.submit()" switch="info" {{ $app->notifikasi == 'on' ? 'checked' : '' }}>
                                <label class="form-label" for="switch" data-on-label="On" data-off-label="Off"></label>
                            </form>
                            </div>

                        </div>
                        <hr>
                     <form action="/app/smtp/{{ encrypt($app->id) }}/update" method="POST">
                        @csrf
                            <div class="col-md-12 mb-3 font-size-12">
                                <p class="font-size-12 mb-1">Driver <i class="small">(contoh: smtp)</i></small></p>
                                <input type="text" class="font-size-12 form-control form-control-sm" name="driver" value="{{ $app->driver }}" @if($app->notifikasi == 'on') disabled style="background:#ddd;" @endif required>
                                @error('driver') 
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-md-12 mb-3 font-size-12">
                                <p class="font-size-12 mb-1">Host <i class="small">(contoh: smtp.mailtrap.io)</i></small></p>
                                <input type="text" name="host" class="form-control form-control-sm" value="{{ $app->host }}" @if($app->notifikasi == 'on') disabled style="background:#ddd;" @endif required>
                                @error('host') 
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-md-12 mb-3 font-size-12">
                                <p class="font-size-12 mb-1">SSL/TLS</p>
                                <input type="text" class="font-size-12 form-control form-control-sm" name="ssl_tls" value="{{ $app->ssl_tls }}" @if($app->notifikasi == 'on') disabled style="background:#ddd;" @endif required>
                                @error('ssl_tls') 
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-md-12 mb-3 font-size-12">
                                <p class="font-size-12 mb-1">Port</p>
                                <input type="text" class="font-size-12 form-control form-control-sm" name="port" value="{{ $app->port }}" @if($app->notifikasi == 'on') disabled style="background:#ddd;" @endif required>
                                @error('port') 
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-md-12 mb-3 font-size-12">
                                <p class="font-size-12 mb-1">Username </p>
                                <input type="text" class="font-size-12 form-control form-control-sm font-size-12 @error('username') is-invalid @enderror" name="username" required value="{{ $app->username }}" @if($app->notifikasi == 'on') disabled style="background:#ddd;" @endif required>
                                @error('username') 
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-md-12 mb-3 font-size-12">
                                <p class="font-size-12 mb-1">Password</p>
                                <input type="text" class="font-size-12 form-control form-control-sm font-size-12 @error('pass') is-invalid @enderror" name="pass" required value="{{ decrypt($app->pass) }}" @if($app->notifikasi == 'on') disabled style="background:#ddd;" @endif required>
                                @error('password') 
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-md-12 mb-3 font-size-12">
                                <p class="font-size-12 mb-1">Dikirim dari </p>
                                <input type="email" class="font-size-12 form-control form-control-sm font-size-12 @error('from') is-invalid @enderror" name="from" required value="{{ $app->from }}" @if($app->notifikasi == 'on') disabled style="background:#ddd;" @endif required>
                                @error('from') 
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            @if($app->notifikasi == 'off')
                            <div class="mb-4 ">
                                <button name="smtp" value="smtp" class="btn btn-sm btn-success waves-effect waves-light py-0"> <i class="mdi mdi-content-save font-size-17" ></i> Simpan </button>
                            </div>
                            @endif
                        
                        </form>                         
                        </div>
                        <i class="small">Keterangan:<br>
                            - Jika Fitur SMTP kosong/tidak diisi atau status OFF, maka firtur <u>Reset Password</u> tidak bisa digunakan.
                        </i>
                    </div>

            </div>
    @endif

@endsection

@section('js')
@endsection