@extends('layouts.main')

@section('content')
  <!-- home section start -->
  <section class="home" id="home">
      <div class="row">
          <div class="content">
              <h3>Perpustakaan digital</h3>
              <p><b>Perpustakaan digital</b> adalah perpustakaan yang mempunyai koleksi buku sebagian besar dalam bentuk format digital dan yang bisa diakses dengan komputer. Jenis perpustakaan ini berbeda dengan jenis perpustakaan konvensional yang berupa kumpulan buku tercetak, film mikro (microform dan microfiche), ataupun kumpulan kaset audio, video, dll. Isi dari perpustakaan digital berada dalam suatu komputer server yang bisa ditempatkan secara lokal, maupun di lokasi yang jauh, namun dapat diakses dengan cepat dan mudah lewat jaringan komputer.</p>
              <a href="/blog" class="btn">Lihat Buku</a>
            </div>
            
            <div class="swiper books-slider">
                <div class="swiper-wrapper">
                    @foreach ($posts->take(7) as $post)
                        <a href="#" class="swiper-slide"><img src="{{ asset('storage/' . $post->image) }}"></a>
                    @endforeach
                </div>
                <img src="img/stand3.png" alt="stand books" class="stand">
            </div>
      </div>
    </section>
    <img class="mouseGif" src="img/ms.gif" alt="loader">
    <div class="BabukMeaning">
        <p>BaBuk adalah perpustakaan digital yang memudahkan Anda membaca buku di mana saja dan kapan saja. Nikmati koleksi lengkap dan rekomendasi personal dalam satu aplikasi. Bawa perpustakaan ke ujung jari Anda dengan BaBuk!</p>
    </div>
  <!-- home section end -->

  {{-- kelebihan section start --}}
  <section class="featured" id="featured">
    <h1 class="heading"><span>Kelebihan BaBuk</span></h1>

    <div class="swiper featured-slider">
        <div class="swiper-wrapper">
            <div class="swiper-slide box">
                <div class="text">
                    <p><span><b>Keamanan</b></span><br><br>Keamanan aplikasi melindungi data dan sistem dari ancaman melalui otentikasi, otorisasi, enkripsi, pengelolaan kerentanan, monitoring, penanganan insiden, dan keamanan jaringan untuk memastikan aplikasi tetap aman dan terpercaya.</p>
                    <i class='bx bx-chevrons-up'></i>
                </div>
                <div class="image">
                    <img src="/img/shield.jpg" alt="">
                </div>
            </div>
            <div class="swiper-slide box">
                <div class="text">
                    <p><span><b>Keamanan</b></span><br><br>Keamanan aplikasi melindungi data dan sistem dari ancaman melalui otentikasi, otorisasi, enkripsi, pengelolaan kerentanan, monitoring, penanganan insiden, dan keamanan jaringan untuk memastikan aplikasi tetap aman dan terpercaya.</p>
                    <i class='bx bx-chevrons-up'></i>
                </div>
                <div class="image">
                    <img src="/img/shield.jpg" alt="">
                </div>
            </div>
            <div class="swiper-slide box">
                <div class="text">
                    <p><span><b>Keamanan</b></span><br><br>Keamanan aplikasi melindungi data dan sistem dari ancaman melalui otentikasi, otorisasi, enkripsi, pengelolaan kerentanan, monitoring, penanganan insiden, dan keamanan jaringan untuk memastikan aplikasi tetap aman dan terpercaya.</p>
                    <i class='bx bx-chevrons-up'></i>
                </div>
                <div class="image">
                    <img src="/img/shield.jpg" alt="">
                </div>
            </div>
            <div class="swiper-slide box">
                <div class="text">
                    <p><span><b>Keamanan</b></span><br><br>Keamanan aplikasi melindungi data dan sistem dari ancaman melalui otentikasi, otorisasi, enkripsi, pengelolaan kerentanan, monitoring, penanganan insiden, dan keamanan jaringan untuk memastikan aplikasi tetap aman dan terpercaya.</p>
                    <i class='bx bx-chevrons-up'></i>
                </div>
                <div class="image">
                    <img src="/img/shield.jpg" alt="">
                </div>
            </div>
            <div class="swiper-slide box">
                <div class="text">
                    <p><span><b>Keamanan</b></span><br><br>Keamanan aplikasi melindungi data dan sistem dari ancaman melalui otentikasi, otorisasi, enkripsi, pengelolaan kerentanan, monitoring, penanganan insiden, dan keamanan jaringan untuk memastikan aplikasi tetap aman dan terpercaya.</p>
                    <i class='bx bx-chevrons-up'></i>
                </div>
                <div class="image">
                    <img src="/img/shield.jpg" alt="">
                </div>
            </div>
            <div class="swiper-slide box">
                <div class="text">
                    <p><span><b>Keamanan</b></span><br><br>Keamanan aplikasi melindungi data dan sistem dari ancaman melalui otentikasi, otorisasi, enkripsi, pengelolaan kerentanan, monitoring, penanganan insiden, dan keamanan jaringan untuk memastikan aplikasi tetap aman dan terpercaya.</p>
                    <i class='bx bx-chevrons-up'></i>
                </div>
                <div class="image">
                    <img src="/img/shield.jpg" alt="">
                </div>
            </div>
        </div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>
  </section>
  {{-- kelebihan section end --}}

  {{-- featured section start --}}
  <section class="featured" id="featured">
    <h1 class="heading"><span>Fitur Utama</span></h1>
    <div class="container text-center">
        <div class="row justify-content-md-center">
          <div class="col col-lg-2">
            <h1>Dashboard Analyst</h1>
            <h1>Dashboard Analyst</h1>
            <h1>Dashboard Analyst</h1>
          </div>
          <div class="col-md-auto">
            <img src="img/fotoMenuUtama.png" alt="">
          </div>
          <div class="col col-lg-2">
            <h1>Dashboard Analyst</h1>
            <h1>Dashboard Analyst</h1>
          </div>
        </div>
    </div>
  </section>
  {{-- featured section end --}}

  {{-- manfaat section start --}}
  <section class="featured" id="featured">
    <h1 class="heading"><span>Manfaat BaBuk</span></h1>

  </section>
  {{-- manfaat section end --}}

  {{-- Video start --}}
  <iframe class="video" src="https://www.youtube.com/embed/obd10them10?si=yZf4sao8UXaNQmd1&autoplay=1&mute=1"></iframe>
  {{-- Video end --}}

  <!-- footer section start -->
  <section class="footer">
      <div class="box-container">
          <div class="box">
              <h3>Lokasi</h3>
              <a href="" class="fas fa-map-market-alt"> Indonesia </a>
          </div>
          <div class="box">
              <h3>Link</h3>
              <a href="/home" class="fas fa-arrow-right"> Home </a>
              <a href="/blog" class="fas fa-arrow-right"> Buku </a>
              <a href="/categories" class="fas fa-arrow-right"> Kategori </a>
          </div>
          <div class="box">
              <h3>Kontak saya</h3>
              <a href="#" class="fas fa-phone"> +62 813-1702-2906 </a>
              <a href="#" class="fas fa-envelope"> ryanhandika712@gmail.com </a>
              <img src="img/worldmap.png" alt="map" class="map">
          </div>
      </div>
      <div class="credit">created by <span>ryanhandhika</span> | all rights reserved!</div>
  </section>
  <!-- footer section end -->

  <!-- loader start -->
  {{-- <div class="loader-container">
      <img src="img/loader.gif" alt="loader">
  </div> --}}
  <!-- loader end -->

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        const motivasi = [
            "Belajar adalah kunci kesuksesan.",
            "Teruslah belajar untuk mengembangkan diri.",
            "Kesabaran dan ketekunan adalah kunci dalam belajar.",
            "Jangan pernah berhenti belajar, dunia selalu menawarkan sesuatu yang baru.",
            "Pendidikan adalah investasi terbaik untuk masa depan.",
        ];

        function animateText(index) {
            const h3 = document.getElementById('typed-text');
            const text = motivasi[index];
            let i = 0;

            while (h3.firstChild) {
            h3.removeChild(h3.firstChild);
            }

            function type() {
            if (i < text.length) {
                const span = document.createElement('span');
                span.textContent = text.charAt(i);
                h3.appendChild(span);
                i++;
                setTimeout(type, 100); // Waktu delay antar huruf
            }
            }

            type();
        }

        function eraseText() {
            const h3 = document.getElementById('typed-text');
            const spans = h3.querySelectorAll('span');

            let i = spans.length - 1;

            function erase() {
            if (i >= 0) {
                spans[i].style.visibility = 'hidden';
                i--;
                setTimeout(erase, 50); // Waktu delay antar penghapusan huruf
            }
            }

            erase();
        }

        let index = 0;
        function changeMotivasi() {
            animateText(index);
            setTimeout(() => {
            eraseText();
            index = (index + 1) % motivasi.length;
            setTimeout(changeMotivasi, 5000); // Waktu delay antar motivasi
            }, 10000); // Waktu tampil motivasi sebelum dihapus
        }

        changeMotivasi();
    </script>

@endsection