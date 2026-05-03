@extends('layouts.main')

@section('content')
  <!-- home section start -->
  <section class="home" id="home">
      <div class="row">
          <div class="content">
              <h3>Perpustakaan</h3>
              <p><b>Perpustakaan</b> adalah institusi yang mengumpulkan pengetahuan tercetak dan terekam, mengelolanya dengan cara khusus guna memenuhi kebutuhan intelektualitas para penggunanya melalui beragam cara interaksi pengetahuan.</p>
              <a href="/blog" class="btn">Lihat Buku</a>
            </div>
            
            <div class="swiper books-slider">
                <div class="swiper-wrapper">
                    {{-- @foreach ($posts->take(7) as $post)
                        <a href="#" class="swiper-slide"><img src="{{ asset('storage/' . $post->image) }}"></a>
                    @endforeach --}}
                    <a href="#" class="swiper-slide"><img src="{{ asset('/img/b1.png') }}"></a>
                    <a href="#" class="swiper-slide"><img src="{{ asset('/img/b1.png') }}"></a>
                    <a href="#" class="swiper-slide"><img src="{{ asset('/img/b1.png') }}"></a>
                    <a href="#" class="swiper-slide"><img src="{{ asset('/img/b1.png') }}"></a>
                </div>
                <img src="img/stand3.png" alt="stand books" class="stand">
            </div>
      </div>
  </section>
  <!-- home section end -->

    <!-- deal section start -->
    <section class="deal">
        <h1 class="heading"><span>Manfaat membaca</span></h1>
        <iframe class="video" src="https://www.youtube.com/embed/obd10them10?si=yZf4sao8UXaNQmd1&autoplay=1&mute=1"></iframe>
    </section>
    <!-- deal section end -->

  <!-- newsletter section start -->
  <section class="newsletter">
    <div class="motivasi">
      <h3 id="typed-text"></h3>
    </div>
  </section>
  <!-- newsletter section end -->

  <!-- review section start -->
  <section class="reviews" id="reviews">
      <h1 class="heading"><span>Ulasan Pengguna</span></h1>
      <div class="swiper reviews-slider">
          <div class="swiper-wrapper">
              @foreach ($ulasanAplikasi as $ulasan)
                <div class="swiper-slide box">
                    <img src="img/pic1.jpg" alt="picture">
                    <h3>{{ $ulasan->user->name }}</h3>
                    <p>{{ $ulasan->ulasanAplikasi }}</p>
                    <div class="stars">
                        @for ($i = 1; $i <= $ulasan->ratingAplikasi; $i++)
                            <i class="bi bi-star-fill"></i>
                        @endfor
                    </div>
                </div>
              @endforeach
          </div>
      </div>
      <div class="container">
        <div class="row justify-content-end">
            <div class="col-auto">
                <a href="/tambahUlasanAplikasi" class="btn btn-primary">Beri ulasan <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
      </div>    
  </section>
  <!-- review section end -->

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