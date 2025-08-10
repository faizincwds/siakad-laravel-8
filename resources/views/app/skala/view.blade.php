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
                        @include('layouts.model.skalaNilai')
                        <p class="float-start font-size-16 bold">Skala Nilai</p>
                        <button class="font-size-11 float-end btn btn-sm btn-success waves-effect waves-light" data-bs-toggle="modal" data-bs-target=".modal-skala"> <i class="mdi mdi-circle-edit-outline" ></i> Tambah </button>
                    </div> 
                    <hr>
                    <div class="col-md-12  bg-white">
                        <div class="table-responsive">
                            <table id="myTableSkala" class="display font-size-11 table align-middle table-striped  table-hover table-sm" style="width: 100%">
                                <thead>
                                    <tr>
                                        <th>Nilai Min</th>
                                        <th>Nilai Max</th>
                                        <th>Nilai Huruf</th>
                                        <th>Nilai Bobot</th>
                                        <th>Predikat</th>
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
            @if (session()->has('addSkala'))
                $('#addSkala').modal('show');
            @endif
            @if (session()->has('editSkala'))
                var idskala = {{ old('keySkala') }};;
                $.get('/skala/' + idskala + '/edit', function (data) {
                    $('#editSkala').modal('show');
                    $('#key').val(data.id_skala);
                    $('#min').val(data.nilai_min);
                    $('#max').val(data.nilai_max);
                    $('#huruf').val(data.nilai_huruf);
                    $('#bobot').val(data.nilai_bobot);
                    $('#predikat').val(data.predikat);
                    $('#form').attr('action','/skala/' + idskala + '/update');
                });
            @endif
            
            $('#myTableSkala').DataTable({
                processing: true,
                serverSide: true,
                ajax: '/json/skala',
                "aLengthMenu": [[25, 50, 100, -1], [25, 50, 100, "All"]],
                "pageLength": 25,

                columns: [
                    {data: 'nilai_min'},
                    {data: 'nilai_max'},
                    {data: 'nilai_huruf'},
                    {data: 'nilai_bobot'},
                    {data: 'predikat'},
                    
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

                }

            });

            $('#myTableSkala').on('click','.edit', function () {

                var idskala = JSON.stringify($(this).data('id'));
                
                $.get('/skala/' + idskala + '/edit', function (data) {

                    
                    $('#editSkala').modal('show');
                    $('#key').val(data.id_skala);
                    $('#min').val(data.nilai_min);
                    $('#max').val(data.nilai_max);
                    $('#huruf').val(data.nilai_huruf);
                    $('#bobot').val(data.nilai_bobot);
                    $('#predikat').val(data.predikat);
                    $('#form').attr('action','/skala/' + idskala + '/update');
                });

            });

            $('#myTableSkala').on('click','.hps', function () {

                var dataId = JSON.stringify($(this).data('id'));
                var dataNama = JSON.stringify($(this).data('nama'));

                Swal.fire({
                title: 'Yakin Hapus?',
                text: 'Skala dengan nilai huruf '+dataNama+' akan hilang!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#ec4561',
                cancelButtonText: 'Batal',
                confirmButtonText: 'Ya, Hapus!'
                }).then((willDelete) => {
                    if (willDelete.isConfirmed) {
                        window.location = '/skala/' + dataId + '/del';
                    }
                })

            });
        
        });
    </script>
@endsection
