@extends('layouts.app')

@section('title')
@endsection

@section('container')
   
    @if (auth()->user()->role != 0) 

        @yield('container')
        <div class="row border mb-4 bg-white">
            <div class="col-sm-12 p-4 mb-4 " >
                <div class="row ">
                    <div class="mb-2">
                        <p class="float-start font-size-12 bold">{{ $title }}</p>
                        <button class=" mx-1 my-1 float-end btn btn-sm btn-success waves-effect waves-light" data-bs-toggle="modal" data-bs-target=".modal-lembaga-1"> <i class="mdi mdi-circle-edit-outline" ></i> Biodata Pribadi </button>
                        <button class=" mx-1 my-1 float-end btn btn-sm btn-success waves-effect waves-light" data-bs-toggle="modal" data-bs-target=".modal-lembaga-1"> <i class="mdi mdi-circle-edit-outline" ></i> Perkuliahan </button>
                    </div> 
                    <hr>
                    <div class="col-md-12  bg-white">
                        data mahasiswa
                    </div>
                </div>
            </div>
        </div>
    @endif

@endsection

@section('js')

@endsection
