<!doctype html>
<html lang="en">
 
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
 
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
 
    <title>Import Excel</title>
</head>
 
<body>
    <div class="container mt-5">
        <h1 class="mt-5 display-4">Import MK Excel</h1>
        
        @if ($errors && $errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error )
                    {{ $error }}
                @endforeach
            </div>
        @endif

        @if (session()->has('failures'))
            <table class="table table-danger">
                <tr>
                    <td>Rows</td>
                    <td>Values</td>
                    <td>Errors</td>
                </tr>
                @foreach (session()->get('failures') as $val)
                    <tr>
                        <td>{{ $val->row(); }}</td>
                        <td>{{ $val->values()[$val->attribute()]; }}</td>
                        <td>
                            <ul>
                                @foreach ($val->errors() as $e)
                                    <li>{{ $e }}</li>
                                @endforeach
                            </ul>
                        </td>
                    </tr>
                @endforeach
            </table>
        @endif

        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Kode MK</th>
                    <th scope="col">Nama MK</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($mk as $item)
                    <tr>
                        <td>{{ $item->kd_mk }}</td>
                        <td>{{ $item->nama_mk }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="row">
            <div class="col-sm-3">
                <form action="/test/import" method="post" enctype="multipart/form-data">
                    @csrf
                    <input type="file" name="file" class="form-control" placeholder="Recipient's username"
                        aria-label="Recipient's username" aria-describedby="button-addon2">
                    <button class="btn btn-primary mt-3" type="submit" id="button-addon2">Import</button>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous">
    </script>
</body>
 
</html>