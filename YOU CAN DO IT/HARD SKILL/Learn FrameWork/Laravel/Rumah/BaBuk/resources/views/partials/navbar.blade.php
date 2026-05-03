<!-- header section start -->
<header class="header">
  <div class="header-1">
      <div class="logo"><i class="fas fa-book"></i> BaBuk </div>

      <form action="/blog" class="search-form" method="GET">
        @if (request('category'))
          <input type="hidden" name="category" value="{{ request('category') }}">
        @endif
        @if (request('author'))
          <input type="hidden" name="author" value="{{ request('author') }}">
        @endif
          <input type="search" name="search" placeholder="search here..." id="search-box" value="{{ request('search') }}">
          <label for="search-box" class="fas fa-search"></label>
      </form>

      <div class="icons">
          @auth
              <li class="nav-item dropdown" style="list-style: none;">
                <a class="nav-link dropdown-toggle fas fa-user" href="#" role="button" data-bs-toggle="dropdown"></a>
                <ul class="dropdown-menu">
                  <li><a class="dropdown-item fs-3 ms-0" href="/dashboard"><i class="bi bi-layout-text-sidebar-reverse"></i> My Dashboard</a></li>
                  <li><hr class="dropdown-divider"></li>
                  <li>
                    <form action="/logout" method="POST">
                      @csrf
                      <button type="submit" class="dropdown-item fs-4"><i class="bi bi-box-arrow-right"></i> Logout</button>
                    </form>
                  </li>
                </ul>
              </li>
            @else
              <li class="nav-item dropdown-belum-login" style="list-style: none;">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Menu</a>
                <ul class="dropdown-menu">
                  <li><a class="dropdown-item fs-3 ms-0" id="search-btn"><i class="fas fa-search"></i> Cari Buku</a></li>
                  <li><a class="dropdown-item fs-3 ms-0" href="/login"><i class="bi bi-box-arrow-in-right"></i> Login</a></li>
                </ul>
              </li>
              <div id="login-btn"><a href="/login"><i class="bi bi-box-arrow-in-right"></i> Login</a></div>
            @endauth
      </div>
  </div>
  
  <div class="header-2">
      <nav class="navbar">
          <a class="{{ $active === "home" ? 'active' : '' }}" href="/">Home</a>
          <a class="{{ $active === "posts" ? 'active' : '' }}" href="/blog">Buku</a>
          <a class="{{ $active === "category" ? 'active' : '' }}" href="/categories">Kategori</a>
      </nav>
  </div>
</header>
<!-- header section end -->

<!-- bottom navbar -->
<nav class="bottom-navbar">
  <a class="fas fa-home" href="/"></a>
  <a class="fas fa-book" href="/blog"></a>
  <a class="fas fa-list" href="/categories"></a>
</nav>