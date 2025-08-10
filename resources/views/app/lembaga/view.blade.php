@extends('layouts.app')

@section('title')
@endsection

@section('container')
   
 
         @include('layouts.model.modelLembaga')  
            @yield('container')
            
            <div class="row border mb-4 bg-white">


                <div class="col-sm-12 p-4 mb-4 " >
                        <div class="row">
                            <div class="mb-2">
                                <p class="float-start font-size-16 bold">Profil Perguruan Tinggi</p>
                                @if(empty($lembaga->kd_lembaga))
                                <button id="addLembaga" class="float-end btn btn-sm btn-success waves-effect waves-light" > <i class="mdi mdi-circle-edit-outline" ></i> Edit </button>
                                @else
                                <button id="editLembaga" data-id="{{ $lembaga->kd_lembaga }}" class="float-end btn btn-sm btn-success waves-effect waves-light" > <i class="mdi mdi-circle-edit-outline" ></i> Edit </button>
                                @endif
                            </div> 
                            <hr>
                             
 
                            <div class="row">
                                <div class="col-md-12 col-lg-4 mb-3">
                                    <p class="form-label font-size-12 mb-1" for="nama_lembaga">Nama Perguruan Tinggi</p>
                                    <input type="text" disabled class="font-size-12 form-control form-control-sm" name="nama_lembaga" required value="{{ $lembaga->nama_lembaga ?? '-'}}">
                                </div>
        
                                <div class="col-md-12 col-lg-4 mb-3">
                                    <p class="form-label font-size-12 mb-1" for="kd_lembaga">Kode PT</p>
                                    <input type="text" disabled class="font-size-12 form-control form-control-sm" name="kd_lembaga" minlength="4" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" required value="{{ $lembaga->kd_lembaga ?? '-'}}">
                                </div>
                                <div class="col-md-12 col-lg-4 mb-3">
                                    <p class="form-label font-size-12 mb-1" for="telepon">Telepon</p>
                                    <input type="text" disabled class="font-size-12 form-control form-control-sm" name="telepon" minlength="4" required value="{{ $lembaga->telepon ?? '-'}}">
                                </div>
                                
                                
                            </div>
                            <div class="row">
                                <div class="col-md-12 col-lg-4 mb-3">
                                    <p class="form-label font-size-12 mb-1" for="faximile">Faximile</p>
                                    <input type="text" disabled class="font-size-12 form-control form-control-sm" name="faximile" minlength="6" value="{{ $lembaga->faximile ?? '-'}}">
                                </div>
                                <div class="col-md-12 col-lg-4 mb-3">
                                    <p class="form-label font-size-12 mb-1" for="email">Email</p>
                                    <input type="email" disabled class="font-size-12 form-control form-control-sm" name="email" required value="{{ $lembaga->email ?? '-'}}">
                                </div>
                                <div class="col-md-12 col-lg-4 mb-3">
                                    <p class="form-label font-size-12 mb-1" for="website">Website</p>
                                    <input type="link" disabled class="font-size-12 form-control form-control-sm" name="website" value="{{ $lembaga->website ?? '-'}}">
                                </div>
                            </div>
                            <div class="row">
                            </div>
                            <div class="row">
                                <div class="col-md-12 col-lg-4 mb-3">
                                    <p class="form-label font-size-12 mb-1" for="jalan">Jalan </p>
                                    <input type="text" disabled class="font-size-12 form-control form-control-sm" name="jalan" required value="{{ $lembaga->jalan ?? '-'}}">
                                </div>
        
                                <div class="col-md-12 col-lg-4 mb-3">
                                    <p class="form-label font-size-12 mb-1" for="dusun">Dusun</p>
                                    <input type="text" disabled class="font-size-12 form-control form-control-sm" name="dusun" value="{{ $lembaga->dusun ?? '-'}}">
                                </div>
        
                                <div class="col-md-12 col-lg-4 mb-3">
                                    <p class="form-label font-size-12 mb-1" for="rt_rw">RT/RW</p>
                                    <input type="text" disabled class="font-size-12 form-control form-control-sm" name="rt_rw" value="{{ $lembaga->rt_rw ?? '-'}}">
                                </div>
                                
                                <div class="col-md-12 col-lg-4 mb-3">
                                    <p class="form-label font-size-12 mb-1" for="kelurahan">Kelurahan</p>
                                    <input type="text" disabled class="font-size-12 form-control form-control-sm" name="kelurahan" value="{{ $lembaga->kelurahan ?? '-'}}">
                                </div>
                                
                                <div class="col-md-12 col-lg-4 mb-3">
                                    <p class="form-label font-size-12 mb-1" for="kota">Kota</p>
                                    <input type="text" disabled class="font-size-12 form-control form-control-sm" name="kota" value="{{ $lembaga->kota ?? '-'}}">
                                </div>
        
                                <div class="col-md-12 col-lg-4 mb-3">
                                    <p class="form-label font-size-12 mb-1" for="kode_pos">Kode POS</p>
                                    <input type="text" disabled class="font-size-12 form-control form-control-sm" name="kode_pos" maxlength="5" minlength="5" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" required value="{{ $lembaga->kode_pos ?? '-'}}">
                                </div>
                            </div>                           
                        </div>
                </div>
            </div>


@endsection

@section('js')
<script>
    $(document).ready( function () {
            @if (session()->has('addLembaga'))
                    $('#modalLembaga').modal('show');
                    $('#tombol').val('Simpan');
                    $('#form').attr('action','/app/lembaga');
            @endif

            @if (session()->has('editLembaga'))
                var kdLembaga =  $(this).data('id');
                $('#modalLembaga').modal('show');
                $('#tombol').val('Simpan Perubahan');
                $('#form').attr('action','/lembaga/' + kdLembaga + '/update');
            @endif

            $('#addLembaga').on('click', function () {
                $('#modalLembaga').modal('show');
                $('#tombol').val('Simpan');
                $('#form').attr('action','/app/lembaga');
            });
            
            
            $('#editLembaga').on('click', function () {
                var kdLembaga =  $(this).data('id');
                $('#modalLembaga').modal('show');
                $('#tombol').val('Simpan Perubahan');
                $('#form').attr('action','/lembaga/' + kdLembaga + '/update');

            });
    }); 
</script>
@endsection