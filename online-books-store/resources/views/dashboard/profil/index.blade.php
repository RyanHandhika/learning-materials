@extends('dashboard.layouts.main')

@section('content')
<div class="container py-4">
    <header class="pb-3 mb-5 border-bottom">
        <h1 class="text-center">{{ $user->name }}</h1>
    </header>

    @if (session()->has('success'))
      <div class="alert alert-success" role="alert">
        {{ session('success') }}
      </div>
    @endif

    <div class="row align-items-md-stretch justify-content-center">
      <div class="col-md-4">
        <div class="p-5 text-bg-dark rounded-3 text-center">
            @if ($user->foto)
              {{-- <img src="{{ asset('storage/' . $user->foto) }}" class="img-thumbnail rounded-circle" width="150"> --}}
              <img src="{{ asset($user->foto) }}" class="img-thumbnail rounded-circle" width="150">
            @else
              <img src="/img/pp.png" alt="Foto Profil" class="img-thumbnail rounded-circle" width="150">
            @endif
            <h2>{{ $user->username }}</h2>
            <p>{{ $user->name }}</p>
            <hr class="border border-light opacity-50">
            <div class="d-flex justify-content-between">
              <p class="m-0">Jumlah Buku Kalian</p>
              <p class="m-0">{{ $user->posts()->count() }}</p>
            </div>
            <hr class="border border-light opacity-50">
            <a href="/dashboard/profil/{{ $user->id }}/edit"><button class="btn btn-outline-light" type="button">Ubah Identitas</button></a>
        </div>
      </div>
      <div class="col-md-7">
        <div class="h-100 p-3 text-bg-dark border rounded-3">
            <h2 class="text-center">Identitas</h2>
            <div>
              <p class="m-0">Nama Pengguna:</p>
              <p class="m-0">{{ $user->username }}</p>
            </div>
            <hr class="border border-light opacity-50">
            <div>
              <p class="m-0">Nama Lengkap:</p>
              <p class="m-0">{{ $user->name }}</p>
            </div>
            <hr class="border border-light opacity-50">
            <div>
              <p class="m-0">Jenis Kelamin:</p>
              <p class="m-0">{{ $user->jenisKelamin }}</p>
            </div>
            <hr class="border border-light opacity-50">
            <div>
              <p class="m-0">Waktu Bergabung:</p>
              <p class="m-0">{{ $user->created_at->diffForHumans() }}</p>
            </div>
            <hr class="border border-light opacity-50">
            <div>
              <p class="m-0">Tentang:</p>
              <p class="m-0">{{ $user->tentang }}</p>
            </div>
            <hr class="border border-light opacity-50">
            <div>
              <p class="m-0">Alamat:</p>
              <p class="m-0">{{ $user->alamat }}</p>
            </div>
        </div>
      </div>
    </div>
  </div>
@endsection