@extends('dashboard.layouts.main')

@section('content')
<div class="container py-4">
  <header class="pb-3 mb-5 border-bottom">
      <h1 class="text-center">{{ $user->name }}</h1>
  </header>

  <div class="row align-items-md-stretch justify-content-center">
    <div class="col-md-4">
      <div class="p-5 text-bg-dark rounded-3 text-center">
        @if ($user->foto)
          <img src="{{ asset('storage/' . $user->foto) }}" class="img-thumbnail rounded-circle" width="150">
        @else
          <img src="/img/pp.png" alt="Foto Profil" class="img-thumbnail rounded-circle" width="150">
        @endif
          <h2>{{ $user->username }}</h2>
          <p>{{ $user->name }}</p>
          <hr class="border border-light opacity-50">
          <a href="/dashboard/profil"><button class="btn btn-outline-light" type="button">Detail Data Diri</button></a>
      </div>
    </div>
    
    <div class="col-md-7">
      <div class="h-100 p-3 text-bg-dark border rounded-3">
          <h2 class="text-center mb-3">Identitas</h2>
          <form action="/dashboard/profil/{{ $user->id }}" method="POST" enctype="multipart/form-data">
            @method('put')
            @csrf

            <div class="mb-3">
              <input type="hidden" name="oldImage" value="{{ $user->foto }}">
              <label for="foto" class="form-label">FOTO (Kosongkan Jika Tidak Mau Diubah) :</label>
              <input class="form-control @error('foto') is-invalid @enderror" type="file" id="foto" name="foto">
              @error('foto')
                <div class="invalid-feedback">
                  {{ $message }}
                </div>
              @enderror
            </div>

            <div class="mb-3">
              <label for="name" class="form-label">Nama Lengkap :</label>
              <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" required value="{{ $user->name }}">
              @error('name')
                  <div class="invalid-feedback">
                    {{ $message }}
                  </div>
              @enderror
            </div>

            <div class="mb-3">
              <label for="tentang" class="form-label">Tentang :</label>
              <input type="text" class="form-control @error('tentang') is-invalid @enderror" id="tentang" name="tentang" required value="{{ $user->tentang }}">
              @error('tentang')
                <div class="invalid-feedback">
                  {{ $message }}
                </div>
              @enderror
            </div>

            <div class="mb-3">
              <label for="alamat" class="form-label">Alamat :</label>
              <input type="text" class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat" required value="{{ $user->alamat }}">
              @error('alamat')
                <div class="invalid-feedback">
                  {{ $message }}
                </div>
            @enderror
            </div>

            <div class="mb-3">
              <label for="jenisKelamin" class="form-label">Jenis Kelamin :</label>
              <select class="form-select" name="jenisKelamin">
                  <option value="-" {{ ($user->jenisKelamin == '-') ? 'selected' : '' }}>-</option>
                  <option value="Laki-laki" {{ ($user->jenisKelamin == 'Laki-laki') ? 'selected' : '' }}>Laki-laki</option>
                  <option value="Perempuan" {{ ($user->jenisKelamin == 'Perempuan') ? 'selected' : '' }}>Perempuan</option>
              </select>
            </div>

            <div class="mb-3">
              <label for="status" class="form-label">Status :</label>
              <select class="form-select" name="status">
                  <option value="-" {{ ($user->status == '-') ? 'selected' : '' }}>-</option>
                  <option value="Lajang" {{ ($user->status == 'Lajang') ? 'selected' : '' }}>Lajang</option>
                  <option value="Berpacaran" {{ ($user->status == 'Berpacaran') ? 'selected' : '' }}>Berpacaran</option>
                  <option value="Menikah" {{ ($user->status == 'Menikah') ? 'selected' : '' }}>Menikah</option>
              </select>
            </div>

            <div class="mb-3">
              <label for="akunMedsos" class="form-label">Akun Medsos :</label>
              <input type="text" class="form-control @error('akunMedsos') is-invalid @enderror" id="akunMedsos" name="akunMedsos" required value="{{ $user->akunMedsos }}">
              @error('akunMedsos')
                <div class="invalid-feedback">
                  {{ $message }}
                </div>
              @enderror
            </div> 

          <button type="submit" class="btn btn-primary w-100 mt-3">Update Data</button>
          </form>
      </div>
    </div>
  </div>
</div>
@endsection