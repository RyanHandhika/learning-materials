<div class="l-navbar" id="nav-bar">
  <nav class="nav">
      <div>
        <a class="nav_logo nav_link {{ Request::is('dashboard') ? 'active' : '' }}" href="/dashboard">
          <i class='bx bx-library nav_logo-icon'></i> <span class="nav_logo-name">Dashboard</span>
        </a>
          <div class="nav_list">

              {{-- @auth
                @if(auth()->user()->privilage === 'peminjam') --}}
                  <a href="/dashboard/bukuPinjaman" class="nav_link {{ Request::is('dashboard/bukuPinjaman*') ? 'active' : '' }}"> 
                    <i class='bx bx-data nav_icon'></i> <span class="nav_name">Buku Pinjaman</span> 
                  </a>
                {{-- @endif
              @endauth --}}
                <a href="/dashboard/profil" class="nav_link {{ Request::is('dashboard/profil*') ? 'active' : '' }}"> 
                  <i class='bx bx-user nav_icon'></i> <span class="nav_name">Profil</span> 
                </a>

                <a href="/blog" class="nav_link"> 
                  <i class='bx bx-book-open nav_icon'></i> <span class="nav_name">Koleksi Buku</span> 
                </a>

                <a href="/dashboard/favorite" class="nav_link {{ Request::is('dashboard/favorite*') ? 'active' : '' }}"> 
                  <i class='bx bx-heart nav_icon'></i> <span class="nav_name">Buku Favorit</span> 
                </a>
              
              @auth
                @if(auth()->user()->privilage === 'admin')
                    <h6 class="nav_link">
                      <span>Administrator</span>
                    </h6>

                    <a href="/dashboard/posts" class="nav_link {{ Request::is('dashboard/posts*') ? 'active' : '' }}"> 
                      <i class='bx bx-message-square-detail nav_icon'></i> <span class="nav_name">Buku Postingan</span> 
                    </a>

                    <a href="/dashboard/categories" class="nav_link {{ Request::is('dashboard/categories*') ? 'active' : '' }}"> 
                      <i class='bx bx-grid nav_icon'></i> <span class="nav_name">Kategori Buku</span> 
                    </a>

                    <a href="/dashboard/tambahPetugas" class="nav_link {{ Request::is('dashboard/tambahPetugas*') ? 'active' : '' }}"> 
                      <i class='bx bx-plus nav_icon'></i> <span class="nav_name">Tambah Petugas</span> 
                    </a>

                    <a href="/dashboard/confirm" class="nav_link {{ Request::is('dashboard/confirm*') ? 'active' : '' }}"> 
                      <i class='bx bx-bell nav_icon'></i> <span class="nav_name">Konfirmasi</span> 
                    </a>
                    @endif
            @endauth

            @auth
                @if(auth()->user()->privilage === 'petugas')
                    <h6 class="nav_link">
                      <span>Petugas</span>
                    </h6>

                    <a href="/dashboard/posts" class="nav_link {{ Request::is('dashboard/posts*') ? 'active' : '' }}"> 
                      <i class='bx bx-message-square-detail nav_icon'></i> <span class="nav_name">Buku Postingan</span> 
                    </a>

                    <a href="/dashboard/categories" class="nav_link {{ Request::is('dashboard/categories*') ? 'active' : '' }}"> 
                      <i class='bx bx-grid nav_icon'></i> <span class="nav_name">Kategori Buku</span> 
                    </a>

                    <a href="/dashboard/confirm" class="nav_link {{ Request::is('dashboard/confirm*') ? 'active' : '' }}"> 
                      <i class='bx bx-bell nav_icon'></i> <span class="nav_name">Konfirmasi</span> 
                    </a>
                    @endif
            @endauth

          </div>
      </div> 
      <form action="/logout" method="POST">
        @csrf
        <button type="submit" class="nav_link px-3" style="background-color: rgba(0, 0, 0, 0); border: 0;">
          <i class='bx bx-log-out nav_icon'></i>
          <span>Keluar</span>
        </button>
      </form>
  </nav>
</div>