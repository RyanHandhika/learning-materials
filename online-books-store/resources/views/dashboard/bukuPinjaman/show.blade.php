@extends('dashboard.layouts.main')

@section('content')
<div class="container">
    <div class="row my-3">
        <div class="col-lg-8">
            {{-- yang di escape (tidak terdapat tag html di dalamnya) --}}
            <h1 class="mb-3">{{ $post->title }}</h1>
            <a href="/dashboard/bukuPinjaman" class="btn btn-success"><i class="bi bi-arrow-left"></i> Back</a>
            {{-- Pengecekan apakah buku sudah difavoritkan --}}
            @php
                $isFavorite = App\Models\koleksiPribadi::where('post_id', $post->id)->where('user_id', Auth::user()->id)->exists();
            @endphp

            @if ($isFavorite)
                <form action="/dashboard/hapusFavorite/{{ $koleksiPribadi->id }}" method="post" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger" type="submit"><i class="bi bi-heart"></i> Batalkan</button>
                </form>
            @else
                <form action="/dashboard/bukuPinjaman/{{ $post->id }}" method="post" class="d-inline">
                    @csrf
                    <input type="hidden" name="user_id" value="{{ Auth::user()->id }}">
                    <input type="hidden" name="post_id" value="{{ $post->id }}">
                    <input type="hidden" name="category_id" value="{{ $post->category_id }}">
                    <input type="hidden" name="keterangan" value="favorite">
                    <button class="btn btn-danger" type="submit"><i class="bi bi-heart"></i> Favorit</button>
                </form>
            @endif
  
            @if ($post->image)
                <div style="max-height: 350px; overflow: hidden;">
                    {{-- <img src="{{ asset('storage/' . $post->image) }}" alt="{{ optional($post->category)->name }}" class="img-fluid mt-3"> --}}
                    <img src="{{ asset($post->image) }}" alt="{{ optional($post->category)->name }}" class="img-fluid mt-3">
                </div>
            @else
                <img src="https://source.unsplash.com/1200x400?{{ optional($post->category)->name }}" alt="{{ optional($post->category)->name }}" class="img-fluid mt-3">
            @endif
            
            <article class="my-3 fs-5">
                {{-- yang tidak di escape (terdapat tag html di dalamnya) --}}
                {!! $post->body !!}
            </article>
        </div>
    </div>
</div>
@endsection