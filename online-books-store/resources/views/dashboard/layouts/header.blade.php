<body id="body-pd">
  <header class="header" id="header">
      <div class="header_toggle"> <i class='bx bx-menu' id="header-toggle"></i> </div>
      @if (Auth::user()->foto)
        <div class="header_img"> 
          {{-- <img src="{{ asset('storage/' . Auth::user()->foto) }}" class="img-thumbnail rounded-circle" width="150"> --}}
          <img src="{{ asset(Auth::user()->foto) }}" class="img-thumbnail rounded-circle" width="150">
        </div>
      @else
        <div class="header_img"> 
          <img src="/img/pp.png" alt="Foto Profil" class="img-thumbnail rounded-circle" width="150">
        </div>
      @endif
  </header>