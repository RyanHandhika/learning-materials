@extends('dashboard.layouts.main')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
  <h1 class="h2">Kategori Buku</h1>
</div>

@if (session()->has('success'))
    <div class="alert alert-success col-lg-6" role="alert">
      {{ session('success') }}
    </div>
@endif

<div class="table-responsive col-lg-6">
    <a href="/dashboard/categories/create" class="btn btn-primary mb-3">Tambah Kategori</a>
    <form action="/dashboard/categories" method="GET">
      <div class="input-group mb-3">
        <input type="text" name="keyword" class="form-control" placeholder="Cari kategori..." value="{{ request('keyword') ?? old('keyword') }}">
        <button class="btn btn-primary" type="submit">Cari</button>
      </div>
    </form>
    <table class="table table-striped table-sm">
      <thead>
        <tr>
          <th scope="col">No</th>
          <th scope="col">Nama Kategori</th>
          <th scope="col">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @if ($categories->isEmpty())
          <div class="alert alert-danger">Data tidak ditemukan</div>
        @else
          @foreach ($categories as $category)
              <tr>
                  <td>{{ $loop->iteration }}</td>
                  <td>{{ $category->name }}</td>
                  <td>
                      {{-- <a href="/dashboard/categories/{{ $category->slug }}" class="badge bg-info"><i class="bi bi-eye"></i></a> --}}
                      <a href="/dashboard/categories/{{ $category->name }}/edit" class="badge bg-warning"><i class="bi bi-pencil-square"></i></a>
                      <form action="/dashboard/categories/{{ $category->name }}" method="POST" class="d-inline">
                        @method('delete')
                        @csrf
                        <button class="badge bg-danger border-0" onclick="return confirm('Are you sure?')"><i class="bi bi-trash"></i></button>
                      </form>
                  </td>
              </tr>
          @endforeach
        @endif
      </tbody>
    </table>
  </div>

@endsection