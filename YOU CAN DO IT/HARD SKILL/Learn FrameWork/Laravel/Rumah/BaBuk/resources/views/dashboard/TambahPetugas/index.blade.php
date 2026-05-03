@extends('dashboard.layouts.main')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
  <h1 class="h2">Officer Data</h1>
</div>

@if (session()->has('success'))
    <div class="alert alert-success col-lg-6" role="alert">
      {{ session('success') }}
    </div>
@endif

<div class="table-responsive col-lg-6">
    <a href="/dashboard/tambahPetugas/create" class="btn btn-primary mb-3">Add new officer</a>
    <form action="/dashboard/tambahPetugas" method="GET">
      <div class="input-group mb-3">
        <input type="text" name="keyword" class="form-control" placeholder="Search..." value="{{ request('keyword') ?? old('keyword') }}">
        <button class="btn btn-primary" type="submit">Search</button>
      </div>
    </form>
    <table class="table table-striped table-sm">
      <thead>
        <tr>
          <th scope="col">No</th>
          <th scope="col">Officer Name</th>
          <th scope="col">Email</th>
        </tr>
      </thead>
      <tbody>
        @if ($users->isEmpty())
          <div class="alert alert-danger">Data tidak ditemukan</div>
        @else
          @foreach ($users as $user)
              <tr>
                  <td>{{ $loop->iteration }}</td>
                  <td>{{ $user->name }}</td>
                  <td>{{ $user->email }}</td>
                  <td>
                      {{-- <a href="/dashboard/tambahPetugas/{{ $user->name }}/edit" class="badge bg-warning"><i class="bi bi-pencil-square"></i></a> --}}
                      <form action="/dashboard/hapusPetugas/{{ $user->id }}" method="POST" class="d-inline">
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