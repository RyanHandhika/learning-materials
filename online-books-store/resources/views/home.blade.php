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
                    @foreach ($posts->take(7) as $post)
                        {{-- <a href="#" class="swiper-slide"><img src="{{ asset('storage/' . $post->image) }}"></a> --}}
                        <a href="#" class="swiper-slide"><img src="{{ asset($post->image) }}"></a>
                    @endforeach
                </div>
                <img src="img/stand.png" alt="stand books" class="stand">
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
              {{-- @foreach ($ulasanAplikasi as $ulasan)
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
              @endforeach --}}
              <div class="swiper-slide box">
                <img src="img/pic1.jpg" alt="picture">
                <h3>Michael Johnson</h3>
                <p>Aplikasi ini sangat membantu dalam meningkatkan produktivitas saya. Antarmuka pengguna yang sederhana membuatnya mudah dipahami, dan fitur-fitur canggihnya membantu saya dalam menyelesaikan tugas-tugas sehari-hari.</p>
                <div class="stars">
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                </div>
            </div>
            
            <div class="swiper-slide box">
                <img src="img/pic2.jpg" alt="picture">
                <h3>Sarah Lee</h3>
                <p>Aplikasi ini sangat mudah digunakan dan memiliki banyak fitur yang berguna. Saya sangat suka dengan antarmuka pengguna yang bersih dan navigasi yang intuitif. Sangat direkomendasikan untuk semua orang yang mencari aplikasi produktivitas yang handal.</p>
                <div class="stars">
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                </div>
            </div>
            
            <div class="swiper-slide box">
                <img src="img/pic3.jpg" alt="picture">
                <h3>John Smith</h3>
                <p>Aplikasi ini telah merubah cara saya mengatur jadwal dan tugas-tugas sehari-hari. Desainnya yang elegan membuat penggunaan aplikasi menjadi menyenangkan. Sangat direkomendasikan untuk semua orang yang ingin meningkatkan efisiensi kerja mereka.</p>
                <div class="stars">
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                </div>
            </div>
            
            <div class="swiper-slide box">
                <img src="img/pic4.jpg" alt="picture">
                <h3>Amanda Brown</h3>
                <p>Aplikasi ini adalah alat yang sangat berguna untuk mengatur dan mengelola pekerjaan saya. Fitur-fiturnya sangat lengkap dan mudah digunakan. Sangat cocok untuk semua orang yang ingin meningkatkan produktivitas mereka.</p>
                <div class="stars">
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                </div>
            </div>
            
            <div class="swiper-slide box">
                <img src="img/pic5.jpg" alt="picture">
                <h3>Emma Wilson</h3>
                <p>Aplikasi ini telah membantu saya dalam mengatur pekerjaan saya dengan lebih efisien. Saya sangat menyukai antarmuka pengguna yang ramah dan fitur-fitur yang lengkap. Sangat direkomendasikan untuk semua orang yang membutuhkan alat manajemen tugas yang handal.</p>
                <div class="stars">
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                </div>
            </div>
          </div>
      </div>
      {{-- <div class="container">
        <div class="row justify-content-end">
            <div class="col-auto">
                <a href="/tambahUlasanAplikasi" class="btn btn-primary">Beri ulasan <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
      </div> --}}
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
              <a href="/" class="fas fa-arrow-right"> Home </a>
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
      <div class="credit">Dibuat oleh <span>ryanhandhika</span> | © [2024]</div>
  </section>
  <!-- footer section end -->

  <!-- loader start -->
  <div class="loader-container">
      <img src="img/loader.gif" alt="loader">
  </div>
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