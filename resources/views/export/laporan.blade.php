<!DOCTYPE html>
<html lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title> Laporan Pelaksanaan TJSLBU </title>
    
	<style>

        .page-break {
                page-break-after: always;
            }

		body {font-family: sans-serif; margin:0; padding:0; }
		.rangkasurat {margin:0 auto;}

        .table2, th, td {
            border: 1px solid black;
            border-collapse: collapse;
            padding: 5px;
        }
	    .tengah {text-align : center; line-height: 5px;}
		.garis1{
		  border-top:3px solid black;
		  height: 2px;
		  border-bottom:1px solid black;
		  margin: 0;
		}
		h1{
			font-size: 20px;
			padding: 4px;
            text-transform: uppercase;
		}
		h2{
			font-size: 18px;
			padding-bottom: 2px;
            text-transform: uppercase;
		}
		h3{
			font-size: 14px;
			padding-top: 5px;
		}
		h4{
			font-size: 12px;
			font-weight: unset;
		}

		.content{
			font-size: 8pt;
			width: 100%;
            /* margin-top: 5%; */
		}

		.ttd{
			font-size: 11pt;
			float: right;
			margin-right: 10%; 
            margin-top: 3%;
		}
		.line-ttd{
			margin-top: 80px;
		}
        .title{
            text-align: center;
            text-transform: uppercase;
            padding: unset;
            margin-bottom: 35px;
        }
		p{
			margin: 0;
		}

	</style>

<script>
    window.onload = function() { window.print() }
</script>
</head>

<body>
<div class = "rangkasurat">
     <table style="width: 100%; border:unset;">
           <tr>
                 {{-- <td style="border:unset;"> <img src="{{ storage_path('/storage/images/logo/' . $kop->fav_app ) }}" width="70px"> </td> --}}
                 <td class = "tengah" style="border:unset;">
                       <h2>{{ $kop->nama_app }}</h2>
                       <h1>DINAS SOSIAL PPPA KABUPATEN BANJARNEGARA</h1>
                       <h4>Telp. {{ $kop->telp }}, email: {{ $kop->email_app }}, website: <a href="/"> {{ url('/') }} </a></h4>
                       <h4>{{ $kop->alamat }}</h4>
                 </td>
            </tr>
     </table >

</div>
 <hr class="garis1"/>

<div class="content">
    <h3 style="text-align: center">LAPORAN PELAKSANAAN TJSLBU</h3>
	<table class="table2" style="width: 100%">
        <thead>
            <tr>
                <th rowspan="2">No</th>
                <th rowspan="2">Badan Usaha</th>
                <th colspan="2">Pelaksanaan</th>
                <th rowspan="2">Program/Kegiatan</th>
                <th rowspan="2">Bidang</th>
                <th colspan="2">Lokasi</th>
                <th rowspan="2">Sasaran</th>
                <th rowspan="2">Volume</th>
                <th rowspan="2">Mekanisme</th>
                <th rowspan="2">Anggaran</th>
                <th rowspan="2">Keterangan</th>
            </tr>
            <tr>
                <th>Hari/Tanggal</th>
                <th>Tahun</th>
                <th>Desa</th>
                <th>Kecamatan</th>
            </tr>
        </thead>
        <tbody>
            @php $i=1 @endphp
            @foreach($data as $d)
            <tr>
                <td>{{ $i++ }}</td>
                <td>{{$d->lembaga}}</td>
                <td>{{ $waktu }}</td>
                <td>{{ date('Y', strtotime($d->waktu)) }}</td>
                <td>{{$d->nama_kegiatan}}</td>
                <td>{{$d->jenis_kegiatan}}</td>
                <td>{{$d->desa}}</td>
                <td>{{$d->kecamatan}}</td>
                <td>{{$d->sasaran}}</td>
                <td>{{$d->volume}}</td>
                <td>{{$d->mekanisme}}</td>
                <td>Rp {{ number_format($d->anggaran, 0, ',' , '.') }}</td>
                <td>
                    Dibuat: {{ date('d-m-Y H:i:s', strtotime($d->updated_at)) }} <br>
                    <br>Lampiran: 
                    @if($d->lampiran != NULL)
                    <a href="{{ url('storage/images/lampiran/' . $d->lampiran) }} "> File 1 </a>
                    @endif
                    @if($d->link != NULL)
                     | <a href="{{ url('storage/images/lampiran/' . $d->link) }} "> File 2 </a>
                    @endif
                     <br>
                     <br>Catatan: 
                     @if ($d->keterangan != NULL)
                         <br> {{$d->keterangan}} <br>
                     @else
                         -
                     @endif
                     
                </td>
            </tr>
            @endforeach
        </tbody>
        

    </table>
</div>

<div class="ttd">
	<p style="font-size: 9pt">Pimpinan,</p>
	<p class="line-ttd">__________________________</p>

</div>

</body>

</html>