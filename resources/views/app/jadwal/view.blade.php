@extends('layouts.app')

@section('title')
        <!-- DataTables -->
        <link href="../../assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css">
        <link href="../../assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css" rel="stylesheet" type="text/css">
        <!-- Responsive datatable examples -->
        <link href="../../assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css">
@endsection

@section('container')
   
    @if (auth()->user()->role != 0) 
        @yield('container')
        <div class="row border mb-4 bg-white">
                {{-- @include('layouts.model.referensi') --}}
            <div class="card">
                <ul id="myTab" class="nav nav-tabs nav-tabs-custom nav-justified" role="tablist">
                    <li class="nav-item">
                        <a href="#jadwalKuliah" class="nav-link active" data-bs-toggle="tab" role="tab">
                            <span class="d-sm-block font-size-12 bold">Jadwal Perkuliahan</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#jadwalKrs" class="nav-link" data-bs-toggle="tab" role="tab">
                            <span class="d-sm-block font-size-12 bold">Jadwal Pengisian KRS</span>
                        </a>
                    </li>
                </ul>
            </div>
            
            <div class="tab-content">
                    <div class="tab-pane active" id="jadwalKuliah" role="tabpanel">
                            <div class="row float-end m-0 mb-2">
                                <div class="btn-group">
                                    <button id="buatKategori" class="font-size-12 float-end btn btn-sm btn-success waves-effect waves-light"> <i class="mdi mdi-circle-edit-outline" ></i> Buat Jadwal </button>
                                </div>
                            </div>
                            <table id="tableKategori" class="display font-size-12 table align-middle table-hover table-sm" style="width: 100%">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Kategori</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                                
                            </table>
                    </div>

                    <div class="tab-pane" id="jadwalKrs" role="tabpanel">
                            <div class="row float-end m-0 mb-2">
                                <div class="btn-group">
                                    <button id="buatReferensi" class="font-size-12 float-end btn btn-sm btn-success waves-effect waves-light" data-bs-toggle="modal" data-bs-target=".modal-skala"> <i class="mdi mdi-circle-edit-outline" ></i> Buat Jadwal </button>
                                </div>
                            </div>
                            <table id="tableReff"  class="display font-size-12 table align-middle table-hover table-sm" style="width: 100%">
                                <thead>
                                    <tr>
                                        <th>Kategori</th>
                                        <th>Keterangan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                                
                            </table>
                    </div> 
            </div>
        </div>
    @endif

@endsection

@section('js')
    <!-- Required datatable js -->
    <script src="../../assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="../../assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
    <!-- Buttons examples -->
    <script src="../../assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
    <script src="../../assets/libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js"></script>
    
    <script src="../../assets/libs/jszip/jszip.min.js"></script>
    <script src="../../assets/libs/pdfmake/build/pdfmake.min.js"></script>
    <script src="../../assets/libs/pdfmake/build/vfs_fonts.js"></script>
    <script src="../../assets/libs/datatables.net-buttons/js/buttons.html5.min.js"></script>

    <script src="../../assets/libs/datatables.net-buttons/js/buttons.print.min.js"></script>
    <!-- <script src="../../assets/libs/datatables.net-buttons/js/buttons.colVis.min.js"></script> -->
    <!-- Responsive examples -->
    <script src="../../assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
    <script src="../../assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js"></script>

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
    
    <script>
        $('#buatKategori').on('click', function () {
            $('#modalKategori').modal('show');
        });

        $('#buatReferensi').on('click', function () {
            $('#modalReferensi').modal('show');
        });

        $('#tableKategori').on('click','.hps', function () {

            var dataId = $(this).data('id');
            var dataNama = $(this).data('nama');
            // console.log($(this).data('id'));

            Swal.fire({
            title: 'Yakin Hapus?',
            text: 'Kategori "' + dataId + '" pada Tabel Referensi akan ikut terhapus!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#ec4561',
            cancelButtonText: 'Batal',
            confirmButtonText: 'Ya, Hapus!'
            }).then((willDelete) => {
                if (willDelete.isConfirmed) {
                    window.location = '/kategori/' + dataId + '/del';
                }else{
                    toastr.error("Data tidak jadi Dihapus!", null, {closeButton:true, progressBar: true,} )
                }
            })

        });
       
        $('#tableReff').on('click','.hps', function () {

            var dataId = $(this).data('id');
            var dataJenis = $(this).data('kd');
            var dataNama = $(this).data('nama');

            Swal.fire({
            title: 'Yakin Hapus?',
            text: 'Referensi ' + dataJenis +' "'+dataNama+'" akan hilang permanen!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#ec4561',
            cancelButtonText: 'Batal',
            confirmButtonText: 'Ya, Hapus!'
            }).then((willDelete) => {
                if (willDelete.isConfirmed) {
                    window.location = '/referensi/' + dataId + '/del';
                }else{
                    toastr.error("Data tidak jadi Dihapus!", null, {closeButton:true, progressBar: true,} )
                }
            })

        });
    </script>
@endsection
