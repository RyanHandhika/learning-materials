@extends('dashboard.layouts.main')

@section('content')

@if (session('loginBerhasil'))
    <script>
      const Toast = Swal.mixin({
      toast: true,
      position: "top-end",
      showConfirmButton: false,
      timer: 3000,
      timerProgressBar: true,
      didOpen: (toast) => {
        toast.onmouseenter = Swal.stopTimer;
        toast.onmouseleave = Swal.resumeTimer;
      }
      });
      Toast.fire({
        icon: "success",
        title: "{{ session('loginBerhasil') }}"
      });
    </script>
@endif

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
  <h1 class="h2">Selamat datang, {{ auth()->user()->name }}</h1>
</div>

@endsection