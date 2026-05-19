<!DOCTYPE html>
<html>
<head>
    <title>Data Mobil</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        a {
            display: inline-block;
            margin-bottom: 15px;
            padding: 10px 15px;
            background-color: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        a:hover {
            background-color: #218838;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        th {
            background-color: #007bff;
            color: white;
            padding: 10px;
        }

        td {
            padding: 10px;
            text-align: center;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #e9ecef;
        }
    </style>
</head>
<body>

    <h1>Data Mobil</h1>

    <a href="{{ route('mobil.create') }}">
        Tambah Mobil
    </a>

    <table border="1" cellpadding="10">
        <tr>
            <th>No</th>
            <th>Nama Mobil</th>
            <th>Merk</th>
            <th>Warna</th>
            <th>Tahun</th>
            <th>Harga</th>
        </tr>

        @foreach($mobils as $mobil)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $mobil->nama_mobil }}</td>
            <td>{{ $mobil->merk }}</td>
            <td>{{ $mobil->warna }}</td>
            <td>{{ $mobil->tahun }}</td>
            <td>{{ $mobil->harga }}</td>
        </tr>
        @endforeach

    </table>

</body>
</html>