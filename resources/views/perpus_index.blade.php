<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku</title>
    <style>
        body {
            font-family: sans-serif;
            padding: 20px;
        }

        ul {
            list-style-type: square;
        }

        li {
            margin-bottom: 5px;
        }
    </style>
</head>

<body>
    <h1>Daftar Koleksi Buku</h1>
    <ul>
        @foreach($data_buku as $buku)
            <li>{{ $buku }}</li>
        @endforeach
    </ul>
</body>

</html>