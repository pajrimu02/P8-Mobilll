<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mobil</title>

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
            margin-bottom: 20px;
        }

        form {
            width: 400px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        input:focus {
            border-color: #007bff;
            outline: none;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

    <h1>Tambah Mobil</h1>

    <form action="{{ route('mobil.store') }}" method="POST">
        @csrf
        <div>
            <label>Nama Mobil</label>
            <input type="text" name="nama_mobil">
        </div>

        <div>
            <label>Merk</label>
            <input type="text" name="merk">
        </div>

        <div>
            <label>Warna</label>
            <input type="text" name="warna">
        </div>

        <div>
            <label>Harga</label>
            <input type="number" name="harga">
        </div>

        <div>
            <label>Tahun</label>
            <input type="number" name="tahun">
        </div>

        <button type="submit">
            Simpan
        </button>

    </form>

</body>
</html>