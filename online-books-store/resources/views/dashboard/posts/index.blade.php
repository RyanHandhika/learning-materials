@extends('dashboard.layouts.main')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
  <h1 class="h2">Postingan Buku Saya</h1>
</div>

@if (session()->has('success'))
    <script>
      Swal.fire({
        position: "top-end",
        icon: "success",
        title: "{{ session('success') }}",
        showConfirmButton: false,
        timer: 1500
      });
    </script>
@endif

<div class="table-responsive col-lg-8">
    <a href="/dashboard/posts/create" class="btn btn-primary mb-3">Buat postingan baru</a>
    <form action="/dashboard/posts" method="GET">
      <div class="input-group mb-3">
          <input type="text" name="keyword" class="form-control" placeholder="Cari postingan..." value="{{ request('keyword') ?? old('keyword') }}">
          <button class="btn btn-primary" type="submit">Cari</button>
      </div>
    </form>
    <table class="table table-striped table-sm">
      <thead>
        <tr>
          <th scope="col">No</th>
          <th scope="col">Judul</th>
          <th scope="col">Kategori</th>
          <th scope="col">Aksi</th>
          <th scope="col">Stok Buku</th>
        </tr>
      </thead>
      <tbody>
        @if ($posts->isEmpty())
          <div class="alert alert-danger">Data tidak ditemukan</div>
        @else
          @foreach ($posts as $post)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $post->title }}</td>
                <td>{{ optional($post->category)->name }}</td>
                <td>
                  <a href="/dashboard/posts/{{ $post->slug }}" class="badge bg-info"><i class="bi bi-eye"></i></a>
                  <a href="/dashboard/posts/{{ $post->slug }}/edit" class="badge bg-warning"><i class="bi bi-pencil-square"></i></a>
                  <form action="/dashboard/posts/{{ $post->slug }}" method="POST" class="d-inline">
                    @method('delete')
                    @csrf
                    <button class="badge bg-danger border-0" onclick="return confirm('Are you sure?')"><i class="bi bi-trash"></i></button>
                  </form>
                </td>
                <td>{{ $post->stok }}</td>
            </tr>
          @endforeach
        @endif
      </tbody>
    </table>
  </div>

@endsection