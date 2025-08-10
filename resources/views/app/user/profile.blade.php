@extends('layouts.app')

@section('title')
@endsection

@section('container')
   
    
        

            @yield('container')
            
            <div class="row mb-4 bg-white">
        @if (auth()->user()->role !=null OR auth()->user()->role <= 3 )
                <div class="col-md-12 border p-4" >
                    <form action="/reset/{{ encrypt($user->id) }}" method="POST" >
                        @csrf
                        <div class="row">
                            <h6 class="mb-4 font-size-12">Akun Pengguna </h6>
                            <div class="col-md-12 col-lg-3 mb-2">
                                <label class="form-label mb-1 font-size-11" for="nama">Nama</label>
                                <input type="text" class="form-control font-size-11 form-control-sm @error('nama') is-invalid @enderror" id="nama" name="nama" required value="{{ $user->nama }}">
                                @error('nama')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-md-12 col-lg-3 mb-2">
                                <label class="form-label mb-1 font-size-11" for="role">Role</label>
                                <input type="hidden" name="role" value="{{ $user->role }}" >
                                <input type="text" class="form-control font-size-11 form-control-sm @error('role') is-invalid @enderror" id="role" value="{{ $user->role === '1' ? 'Administrator' : 'Users' }}" disabled>
                                @error('role')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-md-12 col-lg-3 mb-2">
                                <label class="form-label mb-1 font-size-11" for="email">Email</label>
                                <input type="text" class="form-control font-size-11 form-control-sm @error('email') is-invalid @enderror" id="email" name="email" required value="{{ $user->email }}" >
                                @error('email')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-md-12 col-lg-3 mb-2">
                                <label class="form-label mb-1 font-size-11" for="username">Username </label>
                                <input type="text" class="form-control font-size-11 form-control-sm" name="username" value="{{ $user->username }}" disabled>
                            </div>
                            <div class="text-center mt-3 mb-4">
                                <button type="submit" name="simpan" value="updateProfil" class="btn btn-sm btn-success font-size-11 py-0 waves-effect waves-light"><i class="mdi mdi-content-save font-size-17" ></i> Update Profil</button>
                            </div>
                        </div>
                    </form>
           

                    <hr class="mt-4">
        @endif
                    <form action="/reset/{{ encrypt($user->id) }}" method="POST" >
                        @csrf
                        <div class="row">
                            <h6 class="mb-4 mt-4 font-size-12">Ganti Password</h6>
                            <div class="col-md-12 col-lg-4 mb-2">
                                <label class="form-label mb-1 font-size-11" for="old_password">Current Password</label>
                                <input type="text" class="form-control font-size-11 form-control-sm @error('old_password') is-invalid @enderror" id="old_password" name="old_password" required >
                                @error('old_password')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-md-12 col-lg-4 mb-2">
                                <label class="form-label mb-1 font-size-11" for="new_password">New Password</label>
                                <input type="text" class="form-control font-size-11 form-control-sm @error('new_password') is-invalid @enderror" id="new_password" name="new_password" required >
                                @error('new_password')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-md-12 col-lg-4 mb-2">
                                <label class="form-label mb-1 font-size-11" for="confirm_password">Confirm Password</label>
                                <input type="text" class="form-control font-size-11 form-control-sm @error('confirm_password') is-invalid @enderror" id="confirm_password" name="confirm_password" required >
                                @error('confirm_password')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="text-center mt-3 mb-4">
                                <button type="submit" name="simpan" value="updatePass" class="btn btn-sm btn-danger font-size-11 py-0 waves-effect waves-light"><i class="mdi mdi-content-save font-size-17" ></i> Ganti Password</button>
                            </div>
                        </div>
                    </form>
                
                </div>
            </div>
            
        

@endsection

@section('js')

@endsection
