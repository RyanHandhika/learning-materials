<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>E-commerce</title>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
  {{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"> --}}
  <link rel="stylesheet" href="css/welcome.css">

</head>

<body class="antialiased">

  {{-- Navbar --}}
  <header class="header">
    <nav>
      <div class="logo">
        <a href="/"><img src="img/logo.png" alt="RFF" width="50"></a>
      </div>
      <input type="checkbox" id="menu-toggle">
      <label for="menu-toggle" class="menu-icon">&#9776;</label>
      @if (Route::has('login'))
        <ul class="menu">
          @auth
          <li>
            <a href="{{ url('/dashboard') }}">Dashboard</a>
          </li>
          @else
          <li>
            <a href="{{ route('login') }}" class="btn btn-primary">Log in</a>
          </li>
          @if (Route::has('register'))
          <li>
            <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
          </li>
          @endif
          @endauth
        </ul>
      @endif
    </nav>
  </header>

  {{-- Content --}}
  <section id="content">
    <div class="container">
      <h2>Menu Makanan</h2>
      <div class="food-container">
        <div class="food-item">
          <img src="img/risolMayo.jpg" alt="Risol Mayo">
          <h3>Risol Mayo</h3>
          <p>Rasakan lelehan mayo di mulut kalian</p>
          <p class="price">Rp 3.000</p>
          <button class="order-button">Pesan Sekarang</button>
        </div>
        <div class="food-item">
          <img src="img/risolMayo.jpg" alt="Risol Mayo">
          <h3>Risol Mayo</h3>
          <p>Rasakan lelehan mayo di mulut kalian</p>
          <p class="price">Rp 3.000</p>
          <button class="order-button">Pesan Sekarang</button>
        </div>
        <div class="food-item">
          <img src="img/risolMayo.jpg" alt="Risol Mayo">
          <h3>Risol Mayo</h3>
          <p>Rasakan lelehan mayo di mulut kalian</p>
          <p class="price">Rp 3.000</p>
          <button class="order-button">Pesan Sekarang</button>
        </div>
        <div class="food-item">
          <img src="img/risolMayo.jpg" alt="Makanan 1">
          <h3>Risol Mayo Lumerrr</h3>
          <p>Rasakan lelehan mayo di mulut kalian</p>
          <p class="price">Rp 3.000</p>
          <button class="order-button">Pesan Sekarang</button>
        </div>
        <div class="food-item">
          <img src="img/risolMayo.jpg" alt="Makanan 1">
          <h3>Risol Mayo Lumerrr</h3>
          <p>Rasakan lelehan mayo di mulut kalian</p>
          <p class="price">Rp 3.000</p>
          <button class="order-button">Pesan Sekarang</button>
        </div>
        <div class="food-item">
          <img src="img/risolMayo.jpg" alt="Makanan 1">
          <h3>Risol Mayo Lumerrr</h3>
          <p>Rasakan lelehan mayo di mulut kalian</p>
          <p class="price">Rp 3.000</p>
          <button class="order-button">Pesan Sekarang</button>
        </div>
      </div>
    </div>
  </section>

  {{-- Diskon & Footer --}}
  <section id="special-offers">
    <div class="container">
      <h2>Promosi Spesial</h2>
      <!-- Daftar promosi spesial -->
      <div class="offer-item">
        <h3>Promo 1</h3>
        <p>Deskripsi promo 1 yang menarik.</p>
      </div>
      <!-- Tambahkan promosi lainnya di sini -->
    </div>
  </section>
  <footer>
    <div class="container">
      <p>&copy; 2023 Nama Restoran Anda. Hak Cipta Dilindungi.</p>
    </div>
  </footer>

  {{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script> --}}
  <script src="js/welcome.js"></script>
</body>

</html>