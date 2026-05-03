@extends('layouts.main')

@section('content')

<div class="container">
    @if (session("success"))
        <p class="alert alert-success mt-5">{{ session("success") }}</p>
    @endif
    @if (session("error"))
        <p class="alert alert-danger mt-5">{{ session("error") }}</p>
    @endif
    <div class="row justify-content-center mt-5 mb-5" style="background: #F3F8FF;">
        <h1 class="heading mt-5 mb-5"><span>Detail Buku</span></h1>
        <hr>
        
        <div class="col-md-4 pb-5">
            <div style=" overflow: hidden;" class="text-center">
                {{-- <img src="{{ asset('storage/' . $post->image) }}" alt="{{ optional($post->category)->name }}" class="img-fluid"> --}}
                <img src="{{ asset($post->image) }}" alt="{{ optional($post->category)->name }}" class="img-fluid">
                <div class="d-flex justify-content-center">
                    <form action="/pinjam" method="POST" id="pinjamForm">
                        @csrf
                        <input type="hidden" name="post_id" value="{{ $post->id }}">
                        <input type="hidden" name="slug" value="{{ $post->slug }}">
                        <input type="hidden" name="peminjam" value="proses">
                        {{-- <button class="btn btn-primary pinjam" id="pinjam" onclick="showConfirmation()" type="button">Pinjam</button> --}}
                        <button class="btn btn-primary pinjam" type="submit" id="pinjam" type="button">Pinjam</button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <h1 class="text-center mb-4 mt-4 pb-5">Deskripsi Buku</h1>
             {{-- yang tidak di escape (terdapat tag html di dalamnya) --}}
             <h4>Judul : {{ $post->title }}</h4>
             <h4>Penulis : <a href="/blog?penulis={{ $post->penulis }}" class="text-decoration-none">{{ $post->penulis }}</a></h4>
             <h4>Kategori : <a href="/blog?category={{ optional($post->category)->slug }}" class="text-decoration-none">{{ optional($post->category)->name }}</a></h4>
             <h4>Isi Buku : {!! $post->excerpt !!}</h4>
        </div>

        <hr class="mt-5">

        <div class="col-md-9">
            <h1 class="mb-3 mt-5">Komentar</h1>
            <form action="/posts" method="post">
                @csrf
                <input type="hidden" name="post_id" value="{{ $post->id }}">
                <input type="hidden" name="slug" value="{{ $post->slug }}">
                <div class="input-group flex-nowrap">
                    <span class="input-group-text" id="addon-wrapping"><h5>Ulasan</h5></span>
                    <textarea name="ulasan" class="form-control fs-5" placeholder="Ulasan..."></textarea>
                </div>
                <div class="input-group flex-nowrap">
                    <span class="input-group-text" id="addon-wrapping"><h5>Rating</h5></span>
                    <select class="form-select fs-4" name="rating">
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                    </select>
                </div>
                <button class="btn" type="submit">Kirim</button>
            </form>
            <div class="komentar">
                @foreach ($ulasan as $review)
                    <hr>
                    <h4>{{ $review->user->username }}</h4>
                    <h5>Rating:
                        @for ($i = 1; $i <= $review->rating; $i++)
                            <i class="bi bi-star-fill"></i>
                        @endfor
                    </h5>
                    <h5>{{ $review->ulasan }}</h5>
                    <h5 class="text-end">{{ $review->created_at->diffForHumans() }}</h5>
                @endforeach
                <hr>
            </div>
        </div>
    </div>
</div>
    
@endsection