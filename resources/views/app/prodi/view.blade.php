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
            <div class="col-sm-12 p-4 mb-4 " >
                <div class="row ">
                    <div class="mb-2">
                        @include('layouts.model.prodi')
                        <p class="float-start font-size-16 bold">Program Studi</p>
                        <button class="font-size-12 float-end btn btn-sm btn-success waves-effect waves-light" data-bs-toggle="modal" data-bs-target=".modal-prodi"> <i class="mdi mdi-circle-edit-outline" ></i> Tambah </button>
                    </div> 
                    <hr>
                    <div class="col-md-12 bg-white">
                        <div class="table-responsive">
                            <table id="myTableProdi" class="display font-size-12 table align-middle table-striped  table-hover table-sm" style="width: 100%">
                                <thead>
                                    <tr>
                                        <th>Kode</th>
                                        <th>Nama</th>
                                        <th>Jenjang</th>
                                        <th>Akreditasi</th>
                                        <th>Kepala Prodi</th>
                                        <th>Aksi</th>
                                    </tr>
                                    
                                </thead>
                                <tbody></tbody>
                                
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-md-12 mt-4 bg-white">
                    <div class="alert alert-danger mt-4 fade show small">
                        <ol class="catatan p-0 m-0">
                            <p class="bold font-size-12 mb-0">Catatan Penting:</p>
                            <li>Jika Program Studi dihapus seluruh data yang terkait dengan Program Studi akan ikut terhapus/hilang <u>Permanen</u>, seperti data [Mata Kuliah, Dosen, Mahasiswa, Pembayaran,dll].</li>
                            <li>Disarankan untuk melakukan <u>Backup data</u> sebelum melakukan penghapusan. </li>
                        </ol>
                    </div>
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
        $(document).ready( function () {
            @if (session()->has('addProdi'))
                $('#addProdi').modal('show');
            @endif
            @if (session()->has('editProdi'))
                var idprodi = {{ old('keyProdi') }};
                $.get('/prodi/' + idprodi + '/edit', function (data) {

                    $('#editProdi').modal('show');
                    $('#key').val(data.id_prodi);
                    $('#kode').val(data.kd_prodi);
                    $('#nama').val(data.nama_prodi);
                    $('#jenjang').val(data.jenjang);
                    $('#akreditasi').val(data.akreditasi);
                    $('#kepala').val(data.kepala);
                    $('#form').attr('action','/prodi/' + idprodi + '/update');
                });
            @endif

            $('#myTableProdi').DataTable({
                processing: true,
                serverSide: true,
                ajax: '/json/prodi',
                "aLengthMenu": [[25, 50, 100, -1], [25, 50, 100, "All"]],
                "pageLength": 25,

                columns: [
                    {data: 'kd_prodi'},
                    {data: 'nama_prodi'},
                    {data: 'jenjang'},
                    {data: 'akreditasi'},
                    {data: 'kepala'},
                    
                    {data: 'action', orderable: false, searchable: false}
                ],

                responsive: true,

                initComplete: function () {
                    

                    var btns = $('.btn-secondary');
                    btns.addClass('btn-sm font-size-9 m-0 float-end');
                    btns.removeClass('dt-button');

                    var dt = $('.dt-buttons');
                    dt.addClass('float-end');

                    var wper = $('.dataTables_filter');
                    var ls = $('.dataTables_length');
                    wper.addClass('d-md-block mx-1');
                    ls.addClass('float-start');
                    // btns.addStyle('p-0');

                }

            });

            $('#myTableProdi').on('click','.edit', function () {

                var idprodi = $(this).data('id');

                $.get('/prodi/' + idprodi + '/edit', function (data) {

                    
                    $('#editProdi').modal('show');
                    $('#key').val(data.id_prodi);
                    $('#kode').val(data.kd_prodi);
                    $('#nama').val(data.nama_prodi);
                    $('#jenjang').val(data.jenjang);
                    $('#akreditasi').val(data.akreditasi);
                    $('#kepala').val(data.kepala);
                    $('#form').attr('action','/prodi/' + idprodi + '/update');
                });

            });

            $('#myTableProdi').on('click','.hps', function () {

                var dataId = JSON.stringify($(this).data('id'));
                var dataNama = JSON.stringify($(this).data('nama'));

                Swal.fire({
                title: 'Yakin Dihapus?',
                text: 'Seluruh data yang terkait dengan prodi '+dataNama+' akan di Hapus Permanen!',
                icon: 'error',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#ec4561',
                cancelButtonText: 'Batal',
                confirmButtonText: 'Ya, Hapus!'
                }).then((willDelete) => {
                    if (willDelete.isConfirmed) {
                        window.location = '/prodi/' + dataId + '/del';
                    }
                })

            });
        
        });
    </script>
@endsection
