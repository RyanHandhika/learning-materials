<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Page</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
        }
        .container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
        }
        h5 {
            margin: 0px;
        }
        table {
            margin-bottom: 10px;
        }
        .formTransaksi {
            display: flex;
            flex-direction: column;
        }
        label {
            font-weight: bold;
            margin-bottom: 10px;
        }
        input[type="text"], input[type="email"], input[type="number"], select {
            border: none;
            width: 50%;
        }
    </style>
    	<script src="https://unpkg.com/jsbarcode@latest/dist/JsBarcode.all.min.js"></script>

</head>
<body>
    <div class="container">
        <h1>Perpustakaan BaBuk</h1>
        <hr>
        <h4>KARTU PEMINJAMAN DAN PENGEMBALIAN BUKU PERPUSTAKAAN BaBuk</h4>
        <div class="formTransaksi">
            <label for="name">Id Peminjam: <input type="text" id="name" name="id" value="{{ $pinjam->id }}"></label>
            <label for="name">Nama Peminjam: <input type="text" id="name" name="nama" value="{{ Auth::user()->name }}"></label>
            <table cellspacing="0" cellpadding="1" border="1px solid black">
                <tr>
                    {{-- <th>No</th> --}}
                    <th>Judul Buku</th>
                    <th>Tgl Peminjaman</th>
                    <th>Tgl Pengembalian</th>
                    <th>Keterangan</th>
                </tr>
                @foreach($peminjam as $pinjam)
                    @if ($pinjam->status_peminjaman === "terpinjam")
                        <tr>
                            {{-- <td>1</td> --}}
                            <td>{{ $pinjam->post->title }}</td>
                            <td>{{ $pinjam->tanggal_peminjam }}</td>
                            <td>{{ $pinjam->tanggal_pengembalian }}</td>
                            <td>{{ $pinjam->status_peminjaman }}</td>
                        </tr>
                    @else
                        <h1 class="text-center">Buku belum dipinjamkan</h1>                            
                    @endif
                @endforeach
            </table>
        </div>
        <h5>Keterangan :</h5>
        <h5>Bukti ini wajib dibawa meminjam/mengembalikan buku</h5>
        <center>
            <svg id="barcode"></svg>
        </center>
    </div>

    <script>
        var element = document.getElementById("barcode");
        JsBarcode(element, "{{ $pinjam->post->id }}");
    </script>
</body>
</html>