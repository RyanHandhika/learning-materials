@extends('dashboard.layouts.main')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
  <h1 class="h2">Buku Pinjaman</h1>
</div>

@if (session()->has('success'))
    <div class="alert alert-success col-lg-8" role="alert">
      {{ session('success') }}
    </div>
@endif

<div class="table-responsive col-lg-8">
    {{-- <a href="/dashboard/posts/create" class="btn btn-primary mb-3">Create new post</a> --}}
    <table class="table table-striped table-sm">
      <thead>
        <tr>
          <th scope="col">No</th>
          <th scope="col">Judul</th>
          <th scope="col">Kategori</th>
          <th scope="col">Status</th>
          <th scope="col">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($peminjam as $pinjam)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $pinjam->post->title }}</td>
                <td>{{ optional($pinjam->post->category)->name }}</td>
                <td>{{ $pinjam->status_peminjaman }}</td>
                @if ($pinjam->status_peminjaman === "terpinjam")
                  <td>
                    <a href="/dashboard/bukuPinjaman/{{ $pinjam->post_id }}" class="badge bg-info"><i class="bi bi-eye"></i></a>
                  </td>
                @else
                  <td>
                    <a href="/dashboard/bukuPinjaman/{{ $pinjam->post_id }}" class="badge bg-info"><i class="bi bi-eye"></i></a>
                    <form action="/dashboard/hapusPinjaman/{{ $pinjam->id }}" method="POST" class="d-inline">
                      @method('delete')
                      @csrf
                      <button class="badge bg-danger border-0" onclick="return confirm('Are you sure?')"><i class="bi bi-trash"></i></button>
                    </form>
                  </td>
                @endif
                </td>
                <td>
                  <a href="/dashboard/buktiPeminjaman/{{ $pinjam->id }}" target="_blank" class="badge bg-primary border-0">Bukti Peminjaman <i class="bi bi-arrow-right"></i></a>
                </td>
            </tr>
        @endforeach
      </tbody>
    </table>
  </div>
@endsection