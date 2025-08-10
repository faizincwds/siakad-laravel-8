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
                        <p class="float-start font-size-12 bold">Data Mahasiswa</p>
                    </div> 
                    <hr>
                    <div class="col-md-12  bg-white">
                        <div class="table-responsive">
                            <div class="row float-end m-0">
                                <div class="btn-group">
                                    <a href="/dosen/export" class="mx-1 float-end btn btn-sm btn-primary waves-effect waves-light font-size-12"> <i class="mdi mdi-download" ></i> Export (.xls)  </a>
                        <a href="/dosen/export/pdf" class="mx-1 float-end btn btn-sm btn-danger waves-effect waves-light font-size-12"> <i class="mdi mdi-download" ></i> Export (.pdf)  </a>
                                </div>
                            </div>
                            <table id="myTableMhs" class="display font-size-11 table align-middle table-hover table-sm" style="width: 100%">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>NIM</th>
                                        <th>Nama</th>
                                        <th>TTL</th>
                                        <th>Jenis Kelamin</th>
                                        <th>Ibu Kandung</th>
                                        <th>Program Studi</th>
                                        <th>Angkatan</th>
                                        <th>Total SKS</th>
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
            
            $('#myTableMhs').DataTable({
                processing: true,
                serverSide: true,
                ajax: '/json/mahasiswa', 
                "aLengthMenu": [[25, 50, 100, -1], [25, 50, 100, "All"]],
                "pageLength": 25,

                columns: [
                    {
                        data: null,
                        render: function (data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    {data: 'nim',},
                    {data: 'nama_mahasiswa',},
                    {data: 'ttl',},
                    {data: 'jenis_kelamin',},
                    {data: 'ibu_kandung',},
                    {
                        data: null,
                        render: function(data, type, row, meta){
                                if(row.kd_prodi){
                                    
                                    return row.nama_prodi;
                                
                                }else{
                                    return null;
                                }
                            },
                    },

                    {data: 'angkatan'},
                    {data: 'total_sks'},
                    
                    {data: 'status_aktif'},
                    // {
                    //     data: null,
                    //     render: function(data, type, row, meta){

                    //         if(row.keterangan == 'Aktif'){
                    //             return '<span class="badge badge-soft-success font-size-12 text-center mt-1"> Aktif</span> ';
                    //         }if(row.keterangan == 'Non-Aktif'){
                    //             return '<span class="badge badge-soft-info font-size-12 text-center mt-1"> Non-Aktif</span> ';
                    //         }if(row.keterangan == 'Mengundurkan Diri'){
                    //             return '<span class="badge badge-soft-danger font-size-12 text-center mt-1"> Mengundurkan Diri</span> ';
                    //         }if(row.keterangan == 'DropOut'){
                    //             return '<span class="badge badge-soft-danger font-size-12 text-center mt-1"> DropOut</span> ';
                    //         }else{
                    //         }if(row.keterangan == 'Lulus'){
                    //             return '<span class="badge badge-soft-info font-size-12 text-center mt-1"> Lulus</span> ';
                    //         }else{
                    //         }if(row.keterangan == 'Wafat'){
                    //             return '<span class="badge badge-soft-danger font-size-12 text-center mt-1"> Wafat</span> ';
                    //         }else{
                    //         }if(row.keterangan == 'Cuti'){
                    //             return '<span class="badge badge-soft-warning font-size-12 text-center mt-1"> Cuti</span> ';
                    //         }else{
                    //             return null;
                    //         }
                    //     }
                    // },
                    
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


            $('#myTableMhs').on('click','.hps', function () {

                var dataId = JSON.stringify($(this).data('id'));
                var dataNama = JSON.stringify($(this).data('nama'));

                Swal.fire({
                title: 'Yakin Hapus?',
                text: 'mhs ' + dataNama + ' akan hilang permanen!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#ec4561',
                cancelButtonText: 'Batal',
                confirmButtonText: 'Ya, Hapus!'
                }).then((willDelete) => {
                    if (willDelete.isConfirmed) {
                        window.location = '/mahasiswa/' + dataId + '/del';
                    }else{
                        toastr.error("Data tidak jadi Dihapus!", null, {closeButton:true, progressBar: true,} )
                    }
                })

            });
        
        });
    </script>

@endsection
