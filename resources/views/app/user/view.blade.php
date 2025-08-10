@extends('layouts.app')

@section('title')
        <!-- DataTables -->
        <link href="../../assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css">
        <link href="../../assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css" rel="stylesheet" type="text/css">
        <!-- Responsive datatable examples -->
        <link href="../../assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css">

@endsection

@section('container')
   
    @if (auth()->user()->role == 1)
    @include('layouts.model.admin') 

        @yield('container')
            <div class="row border mb-4 bg-white font-size-12">

                <div class="card">
                    <!-- Nav tabs -->
                    <ul class="nav nav-tabs nav-tabs-custom nav-justified" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="tab" href="#user" role="tab">
                                <span class="d-sm-block font-size-12 bold">Akun Users</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#admin" role="tab">
                                <span class="d-sm-block font-size-12 bold">Akun Administrator</span>
                            </a>
                        </li>
                        
                    </ul>
                    <!-- Tab content -->
                    <div class="tab-content p-4">

                        <div class="tab-pane active" id="user" role="tabpanel">
                                <div class="table-responsive">
                                    {{-- <p class="bold font-size-12">Akun User</p> --}}
                                   
                                        <table id="myTableUsers" class="display font-size-11 table align-middle table-hover table-sm" style="width: 100%">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Nama</th>
                                                    <th>Username</th>
                                                    <th>Role</th>
                                                    <th>Status</th>
                                                    <th>Log Terakhir</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                </div>
                        </div>

                        <div class="tab-pane" id="admin" role="tabpanel">
                            <div>
                                <div class="table-responsive">
                                    {{-- <p class="bold font-size-12">Akun Administrator</p> --}}
                                    <button type="button" class="btn btn-sm btn-success font-size-11 mb-2 waves-effect waves-light" data-bs-toggle="modal" data-bs-target=".modal-app"><i class="mdi mdi-plus"></i>Tambah Admin</button>
                                        <table id="tabelAdmin" class="font-size-11 table align-middle table-hover  table-sm" style="width: 100%">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Nama</th>
                                                    <th>Email</th>
                                                    <th>Username</th>
                                                    <th>Role</th>
                                                    <th>Log Terakhir</th>
                                                    <th>Dibuat</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ( $admin as $index => $row )
                                                
                                                <tr>
                                                    <td>{{ $index+1 }}</td>
                                                    <td>{{ $row->nama }}</td>
                                                    <td>{{ $row->email }}</td>
                                                    <td>{{ $row->username }}</td>
                                                    <td>
                                                        @if ($row->role == '1')
                                                            Administrator
                                                        @endif
                                                        @if ($row->role == '2')
                                                            Ketua
                                                        @endif
                                                        @if ($row->role == '3')
                                                            Wakil Ketua
                                                        @endif
                                                        @if ($row->role == '4')
                                                            Kepala Prodi
                                                        @endif
                                                        @if ($row->role == '5')
                                                            BAAK
                                                        @endif
                                                        @if ($row->role == '6')
                                                            Staff/Karyawan
                                                        @endif
                                                    </td>

                                                    <td class="small">
                                                        @if ($row->last_login_at)
                                                            {{ $row->last_login_at }} <br>
                                                            IP: {{ $row->last_login_ip }} 
                                                        @else
                                                            <i>empty</i>
                                                        @endif
                                                    </td>
                                                    <td class="small">
                                                         {{ $row->created_at }}
                                                    </td>
                                                    <td>
                                                        
                                                        @if ($row->id != $user->id && $user->role == '1')
                                                            <button data-id="{{ $row->id }}" data-nama="{{ $row->nama }}" type="button" class="btn btn-sm btn-danger py-0 font-size-11">Hapus</button> 
                                                        @endif 
                                                        @if ($row->id == $user->id)
                                                            <a href="/app/user/{{ encrypt($row->id) }}"" type="button" class="btn btn-sm btn-success py-0 font-size-11">Edit</a>
                                                        @endif
                                                    </td>
                                                </tr>
                                                @endforeach
                                                
                                            </tbody>
                                            

                                        </table>
                                </div>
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

        $('#myTableUsers').on('click','.blokir', function () {

            var dataId = JSON.stringify($(this).data('id'));
            var dataNama = JSON.stringify($(this).data('nama'));
            var dataLabel = JSON.stringify($(this).data('label'));

                    Swal.fire({
                        title   : 'Yakin Diblokir?',
                        text    : 'Pengguna dengan nama '+dataNama+' tidak akan bisa login!',
                        icon    : 'warning',
                        showCancelButton    : true,
                        confirmButtonColor  : '#3085d6',
                        cancelButtonColor   : '#ec4561',
                        cancelButtonText    : 'Batal',
                        confirmButtonText   : 'Ya, Blokir!'
                        }).then((willReset) => {

                        if (willReset.isConfirmed) {
                            window.location = '/app/user/'+dataId+'/blokir';
                        }else{
                            toastr.error("User Tidak Jadi Diblokir!", null, {closeButton:true, progressBar: true,} )
                        }
                    })
                 

               
                              

        });


        $('#myTableUsers').on('click','.aktif', function () {

            var dataId = JSON.stringify($(this).data('id'));
            var dataNama = JSON.stringify($(this).data('nama'));
            var dataLabel = JSON.stringify($(this).data('label'));

              Swal.fire({
                        title   : 'Yakin Diaktifkan?',
                        text    : 'Pengguna dengan nama '+dataNama+' dapat kembali login!',
                        icon    : 'warning',
                        showCancelButton    : true,
                        confirmButtonColor  : '#3085d6',
                        cancelButtonColor   : '#ec4561',
                        cancelButtonText    : 'Batal',
                        confirmButtonText   : 'Ya, Aktifkan!'
                        }).then((willReset) => {

                        if (willReset.isConfirmed) {
                            window.location = '/app/user/'+dataId+'/act';
                        }else{
                            toastr.error("User Tidak Jadi Diaktifkan!", null, {closeButton:true, progressBar: true,} )
                        }
                    })

        });

    </script>


    <script>
        $('#myTableUsers').on('click','.hps', function () {

                var dataId = JSON.stringify($(this).data('id'));
                var dataNama = JSON.stringify($(this).data('nama'));

                Swal.fire({
                title: 'Yakin Dihapus?',
                text: 'Seluruh data '+dataNama+' akan terhapus secara permanen!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#ec4561',
                cancelButtonText: 'Batal',
                confirmButtonText: 'Ya, Hapus!'
                }).then((willDelete) => {
                    if (willDelete.isConfirmed) {
                        window.location = '/app/lembaga/'+dataId+'/del';
                    }else{
                        toastr.error("Data tidak jadi dihapus!", null, {closeButton:true, progressBar: true,} )
                    }
                })
            
        });
    </script>

    <script>
        $('#tabelAdmin').on('click','button', function () {

                var dataId = JSON.stringify($(this).data('id'));
                var dataNama = JSON.stringify($(this).data('nama'));

                Swal.fire({
                title: 'Yakin Dihapus?',
                text: 'Akun '+dataNama+' akan terhapus secara permanen!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#ec4561',
                cancelButtonText: 'Batal',
                confirmButtonText: 'Ya, Hapus!'
                }).then((willDelete) => {
                    if (willDelete.isConfirmed) {
                        window.location = '/app/lembaga/'+dataId+'/del';
                    }else{
                        toastr.error("Data tidak jadi dihapus!", null, {closeButton:true, progressBar: true,} )
                    }
                })
            
        });
    </script>
    <script>
        $(document).ready( function () {

            @if (session()->has('addAdmin'))
                $('#addAdmin').modal('show');
            @endif
            
            $('#myTableUsers').DataTable({
                processing: true,
                serverSide: true,
                ajax: '/json/user',
                columns: [
                    {
                        data: null,
                        render: function (data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    {data: 'username'},
                    {data: 'nama'},
                    {
                        data: null,
                        render: function(data, type, row, meta){
                                if(row.account_status == 1){

                                    return ' <span class="badge badge-soft-success font-size-11 rounded-pill text-center"> Terverifikasi</span> ';
                                
                                }else{
                                    return ' <span class="badge badge-soft-danger font-size-11 rounded-pill text-center">Belum Verifikasi</span> ';
                                }
                        }
                        
                    },
                    {
                        data: null,
                        render: function(data, type, row, meta){
                                if(row.blokir == 1){

                                    return ' <span class="badge badge-soft-danger font-size-11 rounded-pill text-center">Diblokir</span> ';
                                
                                }else{
                                    return ' <span class="badge badge-soft-success font-size-11 rounded-pill text-center"> Aktif</span> ';
                                }
                        }
                    },
                    {
                        data: null,
                        render: function(data, type, row, meta){
                                if(row.last_login_at){

                                    return ' <i class="small"> '+ row.last_login_at +' <br> IP: '+ row.last_login_ip +' </i> ';
                                
                                }else{
                                    return ' <i class="font-size-11">Empty</i> ';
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
                    wper.addClass('col-md-6 float-end mb-2 d-md-block mx-2');
                    ls.addClass('float-start');
                    // btns.addStyle('p-0');

                }

            });

            $('#tabelAdmin').DataTable({
                responsive: true,
                initComplete: function () {
                    

                    var btns = $('.btn-secondary');
                    btns.addClass('btn-sm font-size-9 m-0 float-end');
                    btns.removeClass('dt-button');

                    var dt = $('.dt-buttons');
                    dt.addClass('float-end');

                    var wper = $('.dataTables_filter');
                    var ls = $('.dataTables_length');
                    wper.addClass('col-md-6 float-end mb-2 d-md-block mx-2');
                    ls.addClass('float-start');
                    // btns.addStyle('p-0');

                }
            });
        
        });
    </script>
@endsection
