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
                        @include('layouts.model.periode')
                        <p class="float-start font-size-16 bold">Periode</p>
                        <button class="font-size-12 float-end btn btn-sm btn-success waves-effect waves-light" data-bs-toggle="modal" data-bs-target=".modal-periode"> <i class="mdi mdi-circle-edit-outline" ></i> Tambah </button>
                    </div> 
                    <hr>
                    <div class="col-md-12  bg-white">
                        <div class="table-responsive">
                            <table id="myTablePeriode" class="display font-size-12 table align-middle table-hover table-striped table-sm" style="width: 100%">
                                <thead>
                                    <tr>
                                        <th>Kode</th>
                                        <th>Periode</th>
                                        <th>Semester</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                    
                                </thead>
                                <tbody></tbody>
                                
                            </table>
                        </div>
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
            @if (session()->has('addPeriode'))
                $('#addPeriode').modal('show');
            @endif

            @if (session()->has('editPeriode'))
                var idPeriode = {{ old('keyPeriode') }};
                $.get('/periode/' + idPeriode + '/edit', function (data) {
                    $('#editPeriode').modal('show');
                    $('#key').val(data.id_periode);
                    $('#kode').val(data.kd_periode);
                    $('#nama').val(data.nama_periode);
                    $('#semester').val(data.keterangan);
                    $('#form').attr('action','/periode/' + idPeriode + '/update');
                });
            @endif
            
            $('#myTablePeriode').DataTable({
                processing: true,
                serverSide: true,
                ajax: '/json/periode',
                "aLengthMenu": [[25, 50, 100, -1], [25, 50, 100, "All"]],
                "pageLength": 25,

                columns: [
                    {data: 'kd_periode'},
                    {data: 'nama_periode'},
                    {data: 'keterangan'},
                    {
                        data: null,
                        render: function(data, type, row, meta){

                            if(row.status == 1){

                                return '<span class="badge badge-soft-success font-size-12 text-center mt-1"> Aktif</span> ';
                            
                            }else{
                                return null;
                            }
                        }

                        
                    },
                    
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

            $('#myTablePeriode').on('click','.edit', function () {

                var idPeriode = JSON.stringify($(this).data('id'));
                
                $.get('/periode/' + idPeriode + '/edit', function (data) {
                    $('#editPeriode').modal('show');
                    $('#key').val(data.id_periode);
                    $('#kode').val(data.kd_periode);
                    $('#nama').val(data.nama_periode);
                    $('#semester').val(data.keterangan);
                    $('#form').attr('action','/periode/' + idPeriode + '/update');
                });

            });

            $('#myTablePeriode').on('click','.hps', function () {

                var dataId = JSON.stringify($(this).data('id'));
                var dataNama = JSON.stringify($(this).data('nama'));

                Swal.fire({
                title: 'Yakin Hapus?',
                text: 'Periode ' + dataNama + ' akan hilang!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#ec4561',
                cancelButtonText: 'Batal',
                confirmButtonText: 'Ya, Hapus!'
                }).then((willDelete) => {
                    if (willDelete.isConfirmed) {
                        window.location = '/periode/' + dataId + '/del';
                    }
                })

            });
        
        });
    </script>
@endsection
