<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- <meta content="{{ $deskripsi }}" name="description">
    <meta content="{{ $keyword }}" name="keyword"> --}}
    <meta content="Faizin Ahmad" name="author">
    <title> {{ $title ?? ''}} | {{ $app->nama_app ?? ''}}</title>
    @yield('title')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- App favicon -->
    <link rel="shortcut icon" href="../../../storage/images/logo/{{ $app->fav_app ?? '' }}">
    <!-- Bootstrap Css -->
    <link href="../../../assets/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css">
    <!-- Icons Css -->
    <link href="../../../assets/css/materialdesignicons.min.css" rel="stylesheet" type="text/css">
    {{-- <link href="../../../assets/css/icons.min.css" rel="stylesheet" type="text/css"> --}}
    <!-- App Css-->
    <link href="../../../assets/css/app.min.css" id="app-style" rel="stylesheet" type="text/css">
    <!-- Toastr-->
    <link rel="stylesheet" href="../../../assets/css/toastr.min.css">
    <link rel="stylesheet" href="../../../assets/css/sweetalert2.min.css">
</head>

{{-- <body data-sidebar="dark" data-keep-enlarged="true" class="vertical-collpsed bg-white"> --}}
<body data-sidebar="dark" class="bg-white">
    <!-- Begin page -->
    <div id="layout-wrapper">

        <header id="page-topbar">
            <div class="navbar-header">
                <div class="d-flex">
                    <!-- LOGO -->
                    <div class="navbar-brand-box">
                        <a href="/app" class="logo logo-light">
                            <span class="logo-sm">
                                <img src="../../../storage/images/logo/{{ $app->fav_app ?? '' }}" alt="{{ $app->nama_app ?? '' }}" style="height: 30px; color:#fff; font-weight:bold"">
                            </span>
                            <span class="logo-lg">
                                <img src="../../../storage/images/logo/{{ $app->logo_app ?? '' }}" alt="{{ $app->nama_app ?? ''}}" style="height: 30px; color:#fff; font-weight:bold" >
                            </span>
                        </a>
                    </div>

                    <button type="button" class="btn btn-sm px-3 font-size-20 header-item " id="vertical-menu-btn">
                        <i class="mdi mdi-menu"></i>
                    </button>

                </div>

                <div class="d-flex">

                    <div class="dropdown d-inline-block">
                        <button type="button" class="btn header-item waves-effect" id="page-header-user-dropdown"
                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                           {{-- <span class="px-2"> <b> @if (auth()->user()->role == 1) {{ $username }} @else {{ $lembaga }} @endif </b></span> --}}
                           <span class="bold px-2 font-size-12 " style="color:#333547;"> {{ $user->nama ?? '' }} </span>
                            {{-- <img class="rounded-circle header-profile-user" src="../../../storage/images/logo/avatar.jpg" alt="Avatar"> --}}
                            <i class="mdi mdi-account-circle font-size-20 align-middle me-1"></i>
                        </button>

                        <div class="dropdown-menu dropdown-menu-end">
                            <!-- item-->
                            <a class="dropdown-item py-0" href="/app/user/{{ encrypt($user->id) }}"><i class="mdi mdi-account-circle font-size-16 align-middle me-1"></i> <span class="font-size-12">Akun</span></a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item py-0" href="/logout"><i class="mdi mdi-logout font-size-16 align-middle me-1"></i> <span class="font-size-12">Keluar</span></a>

                        </div>
                    </div>


                </div>
            </div>
        </header>

        <!-- ========== Left Sidebar Start ========== -->
        <div class="vertical-menu">

            <div data-simplebar class="h-100">

                <!--- Sidemenu -->
                <div id="sidebar-menu">
                    <!-- Left Menu Start -->

                    <ul class="metismenu list-unstyled" id="side-menu">
                        <li class="menu-title">Main</li>


                        <li class="{{ ($title === 'Dashboard') ? 'active' : '' }}">
                            <a href="/app" class="waves-effect" >
                                <i class="mdi mdi-home font-size-17"></i>
                                <span class="font-size-12">Dashboard</span>
                            </a>
                        </li>

                        {{-- <li class="{{ ($title === 'Pembayaran') ? 'active' : '' }}">
                            <a href="/app/bayar" class="waves-effect">
                                <i class="mdi mdi-bank font-size-17"></i>
                                <span class="font-size-12">Pembayaran</span>
                            </a>
                        </li> --}}

                        <li class="menu-title">Perkuliahan</li>
                        <li class="{{ ($title === 'Perkuliahan') ? 'mm-active' : '' }}">
                            <a href="javascript: void(0);" aria-expanded="true" class="has-arrow waves-effect">
                            <i class="mdi mdi-account-school"></i>
                                <span class="font-size-12">Data Mahasiswa</span>
                            </a>
                            <ul class="sub-menu mm-collapse {{ ($title === 'Perkuliahan') ? 'mm-show' : '' }}" aria-expanded="true" >

                                <li class="mt-2 {{ ($title === 'Perkuliahan') ? 'mm-active' : '' }}">
                                    <a href="/app/mahasiswa"><i class="mdi mdi-account-multiple"></i>
                                        <span class="font-size-12">Mahasiswa</span>
                                    </a>
                                </li>
                                <li class="mt-2 {{ ($title === 'Perkuliahan') ? 'mm-active' : '' }}">
                                    <a href="/app/krs"><i class="mdi mdi-notebook-edit-outline"></i>
                                        <span class="font-size-12">Kartu Rencana Studi</span>
                                    </a>
                                </li>
                                <li class="mt-2 {{ ($title === 'Perkuliahan') ? 'mm-active' : '' }}">
                                    <a href="/app/kelas"><i class="mdi mdi-bookshelf"></i>
                                        <span class="font-size-12">Kelas Perkuliahan</span>
                                    </a>
                                </li>
                                <li class="mt-2 {{ ($title === 'Perkuliahan') ? 'mm-active' : '' }}">
                                    <a href="/app/nilai"><i class="mdi mdi-chart-box-outline"></i>
                                        <span class="font-size-12">Nilai Perkuliahan</span>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="{{ ($title === 'Atur Jadwal') ? 'active' : '' }}">
                            <a href="/app/jadwal" class="waves-effect">
                                <i class="mdi mdi-calendar-clock font-size-17"></i>
                                <span class="font-size-12">Atur Jadwal</span>
                            </a>
                        </li>

                        <li class="menu-title">Master Data</li>

                        <li class="{{ ($title === 'Master Data') ? 'mm-active' : '' }}">
                            <a href="javascript: void(0);" aria-expanded="true" class="has-arrow waves-effect">
                            <i class="mdi mdi-circle-edit-outline"></i>
                                <span class="font-size-12">Master Data</span>
                            </a>
                            <ul class="sub-menu mm-collapse {{ ($title === 'Data Pelengkap') ? 'mm-show' : '' }}" aria-expanded="true" >

                                <li class="mt-2 {{ ($title === 'Profil PT') ? 'mm-active' : '' }}">
                                    <a href="/app/lembaga"><i class="mdi mdi-home-city"></i>
                                        <span class="font-size-12">Profil PT</span>
                                    </a>
                                </li>
                                <li class="mt-2 {{ ($title === 'Program Studi') ? 'mm-active' : '' }}">
                                    <a href="/app/prodi"><i class="mdi mdi-playlist-edit"></i>
                                        <span class="font-size-12">Program Studi</span>
                                    </a>
                                </li>
                                <li class="mt-2 {{ ($title === 'Periode') ? 'mm-active' : '' }}">
                                    <a href="/app/periode"><i class="mdi mdi-calendar"></i>
                                        <span class="font-size-12">Periode</span>
                                    </a>
                                </li>
                                <li class="mt-2 {{ ($title === 'Skala Nilai') ? 'mm-active' : '' }}">
                                    <a href="/app/skala"><i class="mdi mdi-attachment"></i>
                                        <span class="font-size-12">Skala Nilai</span>
                                    </a>
                                </li>
                                <li class="mt-2 {{ ($title === 'Kurikulum') ? 'mm-active' : '' }}">
                                    <a href="/app/kurikulum"><i class="mdi mdi-book-open-page-variant"></i>
                                        <span class="font-size-12">Kurikulum</span>
                                    </a>
                                </li>
                                <li class="mt-2 {{ ($title === 'Mata Kuliah') ? 'mm-active' : '' }}">
                                    <a href="/app/matakuliah"><i class="mdi mdi-book-open-page-variant"></i>
                                        <span class="font-size-12">Mata Kuliah</span>
                                    </a>
                                </li>
                                <li class="mt-2 {{ ($title === 'Ruangan') ? 'mm-active' : '' }}">
                                    <a href="/app/ruangan"><i class="mdi mdi-home"></i>
                                        <span class="font-size-12">Ruangan</span>
                                    </a>
                                </li>
                                <li class="mt-2 {{ ($title === 'Data Dosen') ? 'mm-active' : '' }}">
                                    <a href="/app/dosen"><i class="mdi mdi-account-group"></i>
                                        <span class="font-size-12">Data Dosen </span>
                                    </a>
                                </li>

                                <li class="mt-2 {{ ($title === 'Referensi') ? 'mm-active' : '' }}">
                                    <a href="/app/referensi"><i class="mdi mdi-dots-horizontal-circle-outline"></i>
                                        <span class="font-size-12">Referensi <small>(Optional)</small> </span>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="menu-title">Pengaturan</li>
                        <li class="{{ ($title === 'Setting') ? 'mm-active' : '' }}">
                            <a href="javascript: void(0);" aria-expanded="true" class="has-arrow waves-effect">
                            <i class="mdi mdi-cogs"></i>
                                <span class="font-size-12">Pengaturan</span>
                            </a>
                            <ul class="sub-menu mm-collapse {{ ($title === 'Setting') ? 'mm-show' : '' }}" aria-expanded="true" >

                                <li class="mt-2 {{ ($title === 'Setting ID Aplikasi') ? 'mm-active' : '' }}">
                                    <a href="/app/id-app"><i class="mdi mdi-view-dashboard"></i>
                                        <span class="font-size-12">ID Aplikasi</span>
                                    </a>
                                </li>
                                <li class="mt-2 {{ ($title === 'Setting SMTP') ? 'mm-active' : '' }}">
                                    <a href="/app/smtp"><i class="mdi mdi-database-cog"></i>
                                        <span class="font-size-12">SMTP</span>
                                    </a>
                                </li>
                                <li class="mt-2 {{ ($title === 'Akun Pengguna') ? 'mm-active' : '' }}">
                                    <a href="/app/user"><i class="mdi mdi-incognito"></i>
                                        <span class="font-size-12">Akun Pengguna</span>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="{{ ($title === 'Perbaikan Data Laporan') ? 'active' : '' }}">
                            <a href="/logout" class="waves-effect">
                                <i class="mdi mdi-logout font-size-17"></i>
                                <span class="font-size-12">Keluar</span>
                            </a>
                        </li>

                    </ul>
                </div>
                <!-- Sidebar -->
            </div>
        </div>
        <!-- Left Sidebar End -->
        <div class="main-content">

            <div class="page-content mb-4 ">
                <div class="container-fluid">

                    {{-- <div class="page-title-box pb-0">
                        <div class="row align-items-center">
                            <div class="col-md-12 pb-0">
                                <strong id="printTitle" class="font-size-14 bold">{{ $title }}</strong>
                                <hr>
                            </div>

                        </div>
                    </div> --}}

                        <div class="container-fluid page-title-box mb-4">
                            @yield('container')
                            <!-- start page title -->
                        </div>
                </div>
            </div>
            <!-- End Page-content -->


            <footer class="footer">
                <div class="container-fluid font-size-11">
                    <div class="row">
                        <div class="col-6" style="text-align: left">
                            © 2022 {{ $app->copyright ?? ''}} <span class="d-none d-sm-inline-block"> </span>
                        </div>
                        <div class="col-6" style="text-align: right">
                            <span class="d-sm-inline-block"> Developer: <a href="https://wa.me/6283154800533" target="_blank">Faizin Ahmad</a> | V.2.1.1</span>
                        </div>
                    </div>
                </div>
            </footer>


        </div>
        <!-- end main content-->

    </div>
    <!-- END layout-wrapper -->


    <!-- JAVASCRIPT -->
    <script src="../../../assets/libs/jquery/jquery.min.js"></script>
    <script src="../../../assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../../../assets/libs/metismenu/metisMenu.min.js"></script>
    <script src="../../../assets/libs/simplebar/simplebar.min.js"></script>
    <script src="../../../assets/libs/node-waves/waves.min.js"></script>
    <script src="../../../assets/js/app.js"></script>
    <!-- Sweet Alerts js -->
    <script src="../../../assets/js/sweetalert2.min.js"></script>
    {{-- <script src="../../../assets/js/jquery-3.6.1.min.js"></script> --}}
    <script src="../../../assets/js/toastr.min.js"></script>

    <script>
        @if (session()->has('success'))
            toastr.success(" {{ session('success') }} ", null, {closeButton:true, progressBar: true,})
        @endif

        @if (session()->has('error'))
            toastr.error(" {{ session('error') }} ", null, {closeButton:true, progressBar: true,})
        @endif

        @if (session()->has('info'))
            toastr.info(" {{ session('info') }} ", null, {closeButton:true, progressBar: true,})
        @endif

        @if (session()->has('warning'))
            toastr.warning(" {{ session('warning') }} ", null, {closeButton:true, progressBar: true,})
        @endif
    </script>

    @yield('js')

</body>

</html>
