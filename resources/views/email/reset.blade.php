<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Reset Password</title>
</head>
<body>
    <style>
        body{font-family: Impact, Haettenschweiler, 'Arial Narrow Bold', sans-serif;font-size: 9pt;margin: 0;background-color: #ffffff;}
        a{ text-decoration: none;}

    </style>
    <div class="row">
        <div style="margin: 0 auto;color: #333;padding: 1em; font-size: 8pt;">

            <div style="color: #222; margin: 1.5em 0; font-size: 10pt; font-weight: bold;"> Hai, {{ $nama }} </div>
            <p style="font-size: 9pt">Silahkan klik tombol dibawah untuk mereset password Anda.</p>

            <div style="margin: 2em 0; text-align: center;">
                <a href="{{ $url }}" >
                    <button style="background-color: #1d2737;border: none;color: white;padding: .8em 2em;text-align: center;display: inline-block;font-weight: bold;cursor: pointer;border-radius: 5px;">Reset Password</button>
                </a>
            </div>

            <p style="font-size: 9pt">Jika Anda kesulitan mengklik tombol diatas, copy dan paste URL di bawah ke dalam browser Anda:</p>
            
            <a href="{{ $url }}" style="font-size: 9pt">{{ $url }}</a> <br><br>
            <i style="font-size: 8pt; margin-top:2em 0; ">Catatan: Abaikan pesan ini, jika Anda tidak melakukan hal tersebut.</i>
        </div>

        <div style="margin: 0 auto;padding: 1.5em;text-align: center; border-top: 1px solid #888; color: #888;font-size: 7pt;">
             © {{ date('Y') }} {{ $app }}
        </div>

    </div>
</body>
</html>

