<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Linear Search Visualization</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #6610f2;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background: #e9ecef;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        input,
        button {
            margin-top: 10px;
            padding: 10px;
            width: calc(100% - 22px);
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            background-color: #4CAF50;
            color: white;
            border: none;
        }

        #visualization {
            margin-top: 20px;
        }

        .box {
            display: inline-block;
            width: 30px;
            height: 30px;
            line-height:
                30px;
            margin: 2px;
            background-color: #eee;
            border: 1px solid #ddd;
        }

        .box.found {
            background-color: #4CAF50;
            color: white;
        }

        .box.not-found {
            background-color: #f44336;
            color: white;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Linear Search Visualization</h1>
        {{-- berhsil input data --}}
        <form action="{{ route('cari') }}" method="POST">
            @csrf
            <label for="arrayInput">Masukkan array (dipisahkan koma):</label>
            <input name="array" type="text" id="arrayInput" required>
            <label for="searchElement">Masukkan elemen untuk mencari:</label>
            <input name="cari" type="number" id="searchElement" required>
            <button type="submit" class="btn btn-outline-success">Cari</button>
        </form>
        <div id="result"></div>
        <div id="visualization"></div>
    </div>
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    @if (session('failed'))
        <div class="alert alert-success">
            {{ session('failed') }}
        </div>
    @endif
    {{-- gagal --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $eror)
                    <li>
                        {{ $eror }}
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
    {{-- yang kedua  --}}
    <div class="container">
        <h1>Binary Search Visualization</h1>
        {{-- berhsil input data --}}

        <form action="{{ route('search') }}" method="POST">
            @csrf
            @method('put')
            <label for="arrayInput">Masukkan array (dipisahkan koma):</label>
            <input name="arrayy" type="text" id="arrayInput" required>
            <label for="searchElement">Masukkan elemen untuk mencari:</label>
            <input name="search" type="number" id="searchElement" required>
            <button type="submit" class="btn btn-outline-success">Cari</button>
        </form>
        <div id="result"></div>
        <div id="visualization"></div>
    </div>
</body>

</html>
