@extends('dashboard.layouts.main')

@section('content')
<div class="container">
    <div class="row my-3">
        <div class="col-lg-8">
            {{-- yang di escape (tidak terdapat tag html di dalamnya) --}}
            <h1 class="mb-3">{{ $post->title }}</h1>
            <a href="/dashboard/posts" class="btn btn-success"><i class="bi bi-arrow-left"></i> Back to all my posts</a>
            <a href="/dashboard/posts/{{ $post->slug }}/edit" class="btn btn-warning"><i class="bi bi-pencil-square"></i> Edit</a>
            <form action="/dashboard/posts/{{ $post->slug }}" method="POST" class="d-inline">
                @method('delete')
                @csrf
                <button class="btn btn-danger" onclick="return confirm('Are you sure?')"><i class="bi bi-trash"></i> Delete</button>
            </form>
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