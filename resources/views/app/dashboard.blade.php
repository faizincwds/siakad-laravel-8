@extends('layouts.app')

@section('title')

@endsection

@section('container')

    @if (auth()->user()->role == 1 or $user->role == 2 or $user->role == 3)
        
        @yield('container')
        <div class="row mb-4 font-size-12 bg-white">

            <div class="col-sm-12 col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="me-3">
                                <div class="text-white-75 font-size-12 mb-1">Total Mahasiswa </div>
                                <div class="fw-bold h3">204</div>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-users feather-xl text-white-50"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-12 col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="me-3">
                                <div class="text-white-75 font-size-12 mb-1">Mahasiswa Aktif </div>
                                <div class="fw-bold h3">118</div>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-users feather-xl text-white-50"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-12 col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="me-3">
                                <div class="text-white-75 font-size-12 mb-1">Mahasiswa Lulus </div>
                                <div class="fw-bold h3">38</div>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-users feather-xl text-white-50"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-12 col-md-3">
                <div class="card bg-danger text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="me-3">
                                <div class="text-white-75 font-size-12 mb-2">Periode Aktif </div>
                                <div class="fw-bold h4">2023/2024 Ganjil</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
               

            <div class="col-lg-12 border"> 
                <div class="row">    
                    <div class="col-sm-12 ">
                        <div class="card">
                            <div class="card-body">
                                <canvas id="bulanan" class="mb-4"></canvas>
                                <canvas id="tahunan" class="mb-4"></canvas>
                                <div class="table-responsive">
                                    <table class="table mb-0 font-size-11">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Angkatan</th>
                                                <th>Aktif</th>
                                                <th>Cuti</th>
                                                <th>Non-Aktif</th>
                                                <th>Mengundurkan Diri</th>
                                                <th>Lulusan</th>
                                                <th>Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            {{-- @foreach ($dtlist as $i => $d )                                            --}}
                                                {{-- <tr>
                                                    <td>1</td>
                                                    <td> 2017</td>
                                                    <td> 100</td>
                                                    <td> 100</td>
                                                    <td> 100</td>
                                                    <td> 100</td>
                                                    <td> 10</td>
                                                    <td> 100</td>
                                                </tr> --}}
                                                {{-- @endforeach --}}
                                        </tbody>
                                    </table>

                                </div>
                            </div>
                            <!-- end cardbody -->
                        </div>
                        <!-- end card -->
                    </div> <!-- end col -->
                    <div class="col-sm-12 col-lg-6 ">
                        <div class="card">
                            <div class="card-body">

                                <canvas id="bidang" class="mt-4"></canvas>
                                
                            </div>
                            <!-- end cardbody -->
                        </div>
                        <!-- end card -->
                    </div> <!-- end col -->
                </div>
            </div>
        </div>

    @else 
       

        @yield('container')

        

    @endif
@endsection

@section('js')

<script src="../../assets/js/chart.js"></script>

@endsection
