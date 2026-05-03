@extends('layouts.main')

@section('content')
<section class="featured" id="featured">
    <h1 class="heading"><span>Koleksi Buku</span></h1>
    @if ($posts->count())
    <div class="container">
        <div class="row">
            @foreach ($posts as $post)
                <div class="col-md-3 mb-3">
                    <div class="card">
                        @isset($post->category)
                            <div class="position-absolute px-4 py-2" style="background-color: rgba(0,0,0,0.7);">
                                <a href="/blog?category={{ $post->category->slug }}" class="text-decoration-none text-white fs-3">{{ $post->category->name }}</a>
                            </div>
                        @endisset
                        @if ($post->image)
                            {{-- <img src="{{ asset('storage/' . $post->image) }}" alt="{{ optional($post->category)->name }}" class="img-fluid"> --}}
                            <img src="{{ asset($post->image) }}" alt="{{ optional($post->category)->name }}" class="img-fluid">
                        {{-- @else
                            <img src="https://source.unsplash.com/500x400?{{ $post->category->name }}" class="card-img-top" alt="{{ $post->category->name }}"> --}}
                        @endif
                        <div class="card-body">
                        <h5 class="card-title"><a href="/posts/{{ $post->slug }}" class="text-decoration-none text-dark fs-1">{{ $post->title }}</a></h5>
                        <small class="text-body-secondary fs-5">
                            By. <a href="/blog?penulis={{ $post->penulis }}" class="text-decoration-none">{{ $post->penulis }}</a> {{ $post->created_at->diffForHumans() }} 
                        </small>
                        {{-- <p class="card-text">{{ $post->excerpt }}</p> --}}
                        @if ($post->stok == 0)
                            <div class="alert alert-danger" role="alert">
                                Stok buku sudah habis, coba lain waktu
                            </div>
                        @else
                            <a href="/posts/{{ $post->slug }}" class="text-decoration-none btn btn-primary">Lihat Buku</a>
                        @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @else
        <p class="text-center fs-4">Buku tidak ditemukan.</p>
    @endif
    <div class="d-flex mt-5 justify-content-center">
        {{ $posts->links() }}
    </div>
</section>

@if (session('error'))
    <script>
        alert("{{ session('error') }}");
    </script>
@endif

@endsection