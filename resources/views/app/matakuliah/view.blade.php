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
                    @include('layouts.model.makul')
                        <p class="float-start font-size-16 bold">Mata Kuliah</p>
                        <button class="mx-1 float-end btn btn-sm btn-success waves-effect waves-light font-size-12" data-bs-toggle="modal" data-bs-target=".modal-makul-add"> <i class="mdi mdi-circle-edit-outline" ></i> Tambah </button>
                        <button class="mx-1 float-end btn btn-sm btn-warning waves-effect waves-light font-size-12" data-bs-toggle="modal" data-bs-target=".modal-makul-import"> <i class="mdi mdi-upload" ></i> Import  </button>
                        <a href="/makul/export" class="mx-1 float-end btn btn-sm btn-primary waves-effect waves-light font-size-12"> <i class="mdi mdi-download" ></i> Export (.xls)  </a>
                    </div>
                    <hr>

                    @if (session()->has('failures'))
                    <div class="alert alert-danger alert-dismissible p-1 fade show small" role="alert">

                        <table class=" font-size-12 table table-sm table-danger">
                            <tr>
                                <th>Rows</th>
                                <th>Values</th>
                                <th>Errors</th>
                            </tr>
                            @foreach (session()->get('failures') as $val)
                                <tr>
                                    <td>{{ $val->row(); }}</td>
                                    <td>{{ $val->values()[$val->attribute()]; }}</td>
                                    <td>
                                        <ul style="margin: 0">
                                            @foreach ($val->errors() as $e)
                                                <li>{{ $e }}</li>
                                            @endforeach
                                        </ul>
                                    </td>
                                </tr>
                            @endforeach
                        </table>


                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif
                            <div class="col-sm-12 col-lg-6 font-size-12">
                                <form action="/app/matakuliah/filter" method="POST">
                                    @csrf
                                        <div class="input-group input-group-sm">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text fm-login" style="padding: 5px; border-top-right-radius:unset;border-bottom-right-radius:unset">
                                                    <span class="font-size-12">Filter</span>
                                                </span>
                                            </div>

                                            <select onchange="this.form.submit()"  name="filter" class="form-select font-size-12 form-select-sm" required style="border-top-left-radius:unset;border-bottom-left-radius:unset">
                                                <option value="">-- Tampilkan semua --</option>
                                                @foreach ( $filter as $e )
                                                    {{-- <option value="{{ $e->kode_prodi }}|{{ $e->kode_kurikulum }}" {{ (old('filter') === $e->kode_prodi) ? 'selected=selected' : '' }} > {{ $e->kode_prodi }} - {{ $e->nama_prodi }} - {{ $e->kode_kurikulum }} </option> --}}
                                                    <option
                                                        value="{{ $e->kode_prodi }}|{{ $e->kode_kurikulum }}"
                                                        {{ (old('filter', session('filter')) === ($e->kode_prodi . '|' . $e->kode_kurikulum)) ? 'selected' : '' }}>
                                                        {{ $e->kode_prodi }} - {{ $e->nama_prodi }} ({{ $e->kode_kurikulum }} | {{ $e->total_sks }} sks)
                                                    </option>
                                                @endforeach

                                            </select>
                                        </div>

                                </form>
                            </div>

                    <hr class="mt-4">
                    <div class="col-md-12  bg-white">
                        <div class="table-responsive">
                            <table id="myTableMakul" class="display font-size-12 table align-middle table-hover table-striped table-sm" style="width: 100%">
                                <thead>
                                    <tr>
                                        <th>Kode</th>
                                        <th>Mata Kuliah</th>
                                        <th>SKS</th>
                                        <th>Semester</th>
                                        <th>Program Studi</th>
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
            @if (session()->has('addMk'))
                $('#addMk').modal('show');
            @endif

            @if (session()->has('editMk'))
                var kdMk = {{ old('keyMk') }};
                $.get('/makul/' + kdMk + '/edit', function (data) {
                    $('#editMakul').modal('show');
                    $('#key').val(data.id);
                    $('#kode_mk').val(data.kode_mk);
                    $('#nama').val(data.nama_mk);
                    $('#sks').val(data.sks);
                    $('#semester').val(data.semester);
                    $('#prodi').val(data.kode_prodi);
                    $('#kurikulum').val(data.kode_kurikulum);
                    $('#form').attr('action','/makul/' + kdMk + '/update');
                });
            @endif

            $('#myTableMakul').on('click','.edit', function () {
                var kdMakul = $(this).data('id');

                $.get('/makul/' + kdMakul + '/edit', function (data) {
                    $('#editMakul').modal('show');
                    $('#key').val(data.id);
                    $('#kode_mk').val(data.kode_mk);
                    $('#nama').val(data.nama_mk);
                    $('#sks').val(data.sks);
                    $('#semester').val(data.semester);
                    $('#prodi').val(data.kode_prodi);
                    $('#kurikulum').val(data.kode_kurikulum);
                    $('#form').attr('action','/makul/' + kdMakul + '/update');
                });

            });

            $('#myTableMakul').on('click','.hps', function () {

                var dataId = JSON.stringify($(this).data('id'));
                var dataNama = JSON.stringify($(this).data('nama'));

                Swal.fire({
                title: 'Yakin Hapus?',
                text: 'Mata Kuliah ' + dataNama + ' akan hilang!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#ec4561',
                cancelButtonText: 'Batal',
                confirmButtonText: 'Ya, Hapus!'
                }).then((willDelete) => {
                    if (willDelete.isConfirmed) {
                        window.location = '/makul/' + dataId + '/del';
                    }
                })

            });

            $('#myTableMakul').DataTable({
                processing: true,
                serverSide: true,
                ajax: '/json/makul',
                "aLengthMenu": [[25, 50, 100, -1], [25, 50, 100, "All"]],
                "pageLength": 25,

                columns: [
                    // {
                    //     data: null,
                    //     render: function (data, type, row, meta) {
                    //         return meta.row + meta.settings._iDisplayStart + 1;
                    //     }
                    // },

                    {data: 'kode_mk'},
                    {data: 'nama_mk'},
                    {data: 'sks'},
                    {data: 'semester'},
                    {
                        data: null,
                        render: function(data, type, row) {
                            return row.nama_prodi + ' (' + row.kode_kurikulum + ')';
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

        });
    </script>

@endsection

