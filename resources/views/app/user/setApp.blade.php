@extends('layouts.app')

@section('title')
@endsection

@section('container')
   
    @if ($user->role == 1)
         {{-- @include('layouts.model.modelLembaga')   --}}
            @yield('container')
            <div class="row border mb-4 bg-white font-size-12">
                <div class="col-sm-12 p-4 mb-4 " >
                    <div class="row ">
                        <div class="mb-4">
                            <span class="bold font-size-16 mb-3">Identitas Aplikasi</span>
                        </div>
                            <hr>
                            <div class="col-sm-12 col-md-9 mb-4 " >
                                <form action="/app/id-app/{{ encrypt($app->id ?? '') }}/app" method="POST">
                                    @csrf
                                    <div class="row">
                                        
                                        <div class="col-md-12 mb-3 font-size-12">
                                            <p class="font-size-12 mb-1">Judul</p>
                                            <input type="text" class="font-size-12 form-control form-control-sm @error('judul') is-invalid @enderror" name="judul" required value="{{ $app->nama_app ?? ''}}">
                                            @error('judul')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                        <div class="col-md-12 mb-3 font-size-12">
                                            <p class="font-size-12 mb-1">Meta Deskripsi</p>
                                            <textarea name="meta" class="form-control form-control-sm @error('meta') is-invalid @enderror">{{ $app->meta_app ?? ''}}</textarea>
                                            @error('meta')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                        <div class="col-md-12 mb-3 font-size-12">
                                            <p class="font-size-12 mb-1">Meta Keyword</p>
                                            <input type="text" class="font-size-12 form-control form-control-sm @error('keyword') is-invalid @enderror" name="keyword" value="{{ $app->keyword_app ?? ''}}">
                                            @error('keyword')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                        <div class="col-md-12 mb-3 font-size-12">
                                            <p class="font-size-12 mb-1">Hak Cipta</p>
                                            <input type="text" class="font-size-12 form-control form-control-sm @error('copyright') is-invalid @enderror" name="copyright" required value="{{ $app->copyright ?? ''}}">
                                            @error('copyright')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                        <div class="col-md-12 mb-3 font-size-12">
                                            <p class="font-size-12 mb-1">Alamat Email </p>
                                            <input type="email" class="font-size-12 form-control form-control-sm font-size-12 @error('email_app') is-invalid @enderror" name="email_app" required value="{{ $app->email_app ?? ''}}">
                                            @error('email_app')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                        <div class="col-md-12 mb-3 font-size-12">
                                            <p class="font-size-12 mb-1">Telp./Fax </p>
                                            <input type="text" class="font-size-12 form-control form-control-sm font-size-12 @error('telp') is-invalid @enderror" name="telp" value="{{ $app->telp ?? '' }}">
                                            @error('telp')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                        <div class="col-md-12 mb-3 font-size-12">
                                            <p class="font-size-12 mb-1">Waktu Kerja </p>
                                            <input type="text" class="font-size-12 form-control form-control-sm font-size-12 @error('jam') is-invalid @enderror" name="jam" value="{{ $app->jam ?? '' }}">
                                            @error('jam')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                        <div class="col-md-12 mb-3 font-size-12">
                                            <p class="font-size-12 mb-1">Alamat Lengkap </p>
                                            <textarea id="textarea" class="font-size-12 form-control form-control-sm @error('alamat') is-invalid @enderror" name="alamat" >{{ $app->alamat ?? '' }}</textarea>
                                            @error('alamat')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                        <div class="col-md-12 mb-3 font-size-12">
                                            <p class="font-size-12 mb-1">URL Maps </p>
                                            <input type="url" class="font-size-12 form-control form-control-sm font-size-12 @error('maps') is-invalid @enderror" name="maps" value="{{ $app->maps ?? ''}}">
                                            @error('maps')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>

                                        <div class="mb-4 ">
                                            <button name="aplikasi" value="aplikasi" class="btn btn-sm btn-success waves-effect waves-light py-0 font-size-12" title="Update"> <i class="mdi mdi-content-save font-size-16" ></i> Update </button>
                                        </div>
                                                                    
                                    </div>
                                </form>
                            </div>

                            <div class="col-sm-12 col-md-3 mt-4" >
                                <div class="row">
                                    <div class="col-md-12 mb-1">
                                        <div class="mt-4 position-relative">
                                            <div class="text-center">
                                                <p class="mb-1 bold">Favicon</p>
                                                <span title="Logo Favicon"> <img src="../../storage/images/logo/{{ $app->fav_app ?? 'no-image.webp' }}" alt="Logo" class="avatar-xl img-thumbnail font-size-12" style="max-width: 100%; height:auto;"></span>
                                                <p class="small">Format: jpg/jpeg/png</p>
                                                <form action="/app/id-app/{{ encrypt($app->id ?? '') }}" method="POST" enctype="multipart/form-data">
                                                    @csrf
                                                        <div class="input-group has-validation">
                                                            <input type="file" class="form-control form-control-sm @error('file_gambar') is-invalid @enderror" name="file_image" required>
                                                            <button type="submit" name="favicon" value="favicon" class=" form-control-sm btn btn-sm btn-success waves-effect waves-light py-0 px-2 font-size-12" title="Update" >Update</button>
                                                        </div>
                                                    
                                                    @error('file_gambar') 
                                                        <div class="invalid-feedback">
                                                            {{ $message }}
                                                        </div>
                                                    @enderror
                                                </form>     
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="mt-4 position-relative">
                                            <div class="text-center">
                                                <p class="mb-1 bold">Logo Sistem</p>
                                                <span title="Logo Sistem App"> <img src="../../storage/images/logo/{{ $app->logo_app ?? 'no-image.webp' }}" alt="Logo" class="avatar-xl img-thumbnail font-size-12" style="max-width: 100%; height:auto;"></span>
                                                <p class="small">Format: jpg/jpeg/png</p>
                                                <form action="/app/id-app/{{ encrypt($app->id ?? '') }}" method="POST" enctype="multipart/form-data">
                                                    @csrf
                                                        <div class="input-group has-validation">
                                                            <input type="file" class="form-control form-control-sm @error('file_gambar') is-invalid @enderror" name="file_image" required>
                                                            <button type="submit" name="logosim" value="logosim" class=" form-control-sm btn btn-sm btn-success waves-effect waves-light py-0 px-2 font-size-12" title="Update" >Update</button>
                                                        </div>
                                                    
                                                    @error('file_gambar') 
                                                        <div class="invalid-feedback">
                                                            {{ $message }}
                                                        </div>
                                                    @enderror
                                                </form>     
                                            </div>
                                        </div>
                                        <div class="mt-4 position-relative">
                                            <div class="text-center">
                                                <p class="mb-1 bold">Logo Website</p>
                                                <span title="Logo Website"> <img src="../../storage/images/logo/{{ $app->logo_web ?? 'no-image.webp' }}" alt="Logo" class="avatar-xl img-thumbnail font-size-12 " style="max-width: 100%; height:auto;"></span>
                                                <p class="small">Format: jpg/jpeg/png</p>   
                                                <form action="/app/id-app/{{ encrypt($app->id ?? '') }}" method="POST" enctype="multipart/form-data">
                                                    @csrf
                                                        <div class="input-group has-validation">
                                                            <input type="file" class="form-control form-control-sm @error('file_gambar') is-invalid @enderror" name="file_image" required>
                                                            <button type="submit" name="logoweb" value="logoweb" class=" form-control-sm btn btn-sm btn-success waves-effect waves-light py-0 px-2 font-size-12" title="Update" >Update</button>
                                                        </div>
                                                    
                                                    @error('file_gambar') 
                                                        <div class="invalid-feedback">
                                                            {{ $message }}
                                                        </div>
                                                    @enderror
                                                </form>     
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>                
                    </div>
            </div>
    @endif

@endsection

@section('js')
@endsection