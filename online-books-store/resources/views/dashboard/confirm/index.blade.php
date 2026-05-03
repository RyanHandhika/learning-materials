@extends('dashboard.layouts.main')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
  <h1 class="h2">Konfirmasi Peminjaman</h1>
</div>

@if (session()->has('success'))
    <div class="alert alert-success col-lg-6" role="alert">
      {{ session('success') }}
    </div>
@endif

<div class="table-responsive col-lg-6">
    <form action="/dashboard/confirm" method="GET">
      <div class="input-group mb-3">
        <input type="text" name="keyword" class="form-control" placeholder="Cari pinjaman..." value="{{ request('keyword') ?? old('keyword') }}">
        <button class="btn btn-primary" type="submit">Cari</button>
      </div>
    </form>
    <table class="table table-striped table-sm">
      <thead>
        <tr>
          <th scope="col">No</th>
          <th scope="col">Nama Peminjam</th>
          <th scope="col">Judul</th>
          <th scope="col">Status</th>
          <th scope="col">Konfirmasi</th>
        </tr>
      </thead>
      <tbody>
        @if ($peminjam->isEmpty())
          <div class="alert alert-danger">Data tidak ditemukan</div>
        @else
          @foreach ($peminjam as $pinjam)
              <tr>
                  <td>{{ $loop->iteration }}</td>
                  <td>{{ $pinjam->user->name }}</td>
                  <td>{{ $pinjam->post->title }}</td>
                  <td>{{ $pinjam->status_peminjaman }}</td>
                  <td>
                    @if ($pinjam->status_peminjaman == 'proses')
                        <form action="/dashboard/confirm/{{ $pinjam->id }}" method="POST" class="d-inline">
                            @method('PUT')
                            @csrf
                            <button type="submit" class="badge bg-primary border-0" onclick="return confirm('Are you sure?')">
                                <i class='bx bx-user-check fs-1'></i>
                            </button>
                        </form>
                    @else
                        Buku Terkonfirmasi
                    @endif
                </td>
              </tr>
          @endforeach
        @endif
      </tbody>
    </table>
  </div>

@endsection