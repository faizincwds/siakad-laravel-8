<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">
    <title>{{ $title ?? '' }} | {{ $app->nama_app ?? '' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Sistem Informasi Manajemen TanggungJawab Sosial Lingkungan Badan Usaha" name="description">
    <meta content="Faizin Ahmad" name="author">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- App favicon -->
    <link rel="shortcut icon" href="../storage/images/logo/{{ $app->fav_app ?? '' }}">

    <!-- Bootstrap Css -->
    <link href="../assets/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css">
    <!-- Icons Css -->

    <link href="../../assets/css/materialdesignicons.min.css" rel="stylesheet" type="text/css">
    {{-- <link href="../assets/css/icons.min.css" rel="stylesheet" type="text/css"> --}}
    <!-- App Css-->
    <link href="../assets/css/app.min.css" id="app-style" rel="stylesheet" type="text/css">

<style>
    .fm-login{
        border: unset;
        border-radius: unset;
    }
</style>
</head>

<body class="account-pages font-size-12" >

    <div class="account-page-full">
        <div class="card shadow-none" style="background: #f8f8fa;">
            <div class="card-block">
                <div class="account-box">
                    @yield('wrapper')
                </div>
            </div>
        </div>

        {{-- <div class="mt-2  text-center">
            <p class="mt-4">
                <a href="/" class="fw-medium text-success">
                    <i class="fas fa-home h5"></i>
                </a>
            </p>
        </div> --}}

    </div>

<div class="account-copyright">
    <hr>
    <p class="mt-2 font-size-11 text-center">Hak Cipta &copy; <a href="/" class="fw-medium text-success"> {{ $app->copyright ?? '' }} </a> </p>

</div>
    


    <!-- JAVASCRIPT -->
    <script src="../assets/libs/jquery/jquery.min.js"></script>
    <script src="../assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/libs/metismenu/metisMenu.min.js"></script>
    <script src="../assets/libs/simplebar/simplebar.min.js"></script>
    <script src="../assets/libs/node-waves/waves.min.js"></script>


    <script src="../assets/js/app.js"></script>

</body>
</html>
