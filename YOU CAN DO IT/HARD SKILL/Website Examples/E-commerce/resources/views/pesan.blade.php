<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pesan Makanan</title>
  <link rel="stylesheet" href="css/pesan.css"> <!-- Gantilah "style.css" dengan nama file CSS yang sesuai. -->
</head>

<body>
  <header>
    <div class="container">
      <nav class="navbar">
        <a href="/"><img src="img/logo.png" alt="RFF" width="50"></a>
      </nav>
    </div>
  </header>

  <section id="order">
    <div class="container">
      <h2>Pesan Makanan</h2>
      <form action="proses_pesanan.php" method="post"> <!-- Gantilah "proses_pesanan.php" dengan file pemrosesan yang sesuai. -->
        <div class="form-group">
          <label for="nama">Nama:</label>
          <input type="text" id="nama" name="nama" required>
        </div>
        <div class="form-group">
          <label for="alamat">Alamat Pengiriman:</label>
          <input type="text" id="alamat" name="alamat" required>
        </div>
        <div class="form-group">
          <label for="makanan">Pilih Makanan:</label>
          <select id="makanan" name="makanan" required>
            <option value="Makanan 1">Makanan 1</option>
            <option value="Makanan 2">Makanan 2</option>
            <!-- Tambahkan pilihan makanan lainnya di sini -->
          </select>
        </div>
        <div class="form-group">
          <label for="jumlah">Jumlah:</label>
          <input type="number" id="jumlah" name="jumlah" required>
        </div>
        <button type="submit" class="order-button">Pesan Sekarang</button>
      </form>
    </div>
  </section>

  <footer>
    <div class="container">
      <p>&copy; 2023 Nama Restoran Anda. Hak Cipta Dilindungi.</p>
    </div>
  </footer>
</body>

</html>