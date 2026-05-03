<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\User;
use App\Models\Category;
use App\Models\Ulasan;
use App\Models\Peminjam;

use function Laravel\Prompts\alert;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = '';
        if(request('category')){
            $category = Category::firstWhere('slug', request('category'));
            $title = ' in ' . $category->name;
        }
        if(request('penulis')){
            $author = Post::firstWhere('penulis', request('penulis'));
            $title = ' By ' . $author->penulis;
        }
        return view('posts', [
            'title' => 'All Post' . $title,
            'active' => 'posts',
            'posts' => Post::latest()->filter(request(['search', 'category', 'author']))->paginate(8)->withQueryString()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'ulasan' => 'required',
            'rating' => 'required|max:255',
        ]);
    
        $validatedData['user_id'] = auth()->user()->id;
        $validatedData['post_id'] = $request->post_id;
    
        Ulasan::create($validatedData);

        $slug = $request->slug;
    
        return redirect("/posts/{$slug}")->with('success', 'Ulasan anda berhasil terkirim');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        $ulasan = Ulasan::with('user')->where('post_id', $post->id)->get();
        return view('post', [
            "title" => "Single Post",
            'active' => 'posts',
            "post" => $post,
            "ulasan" => $ulasan,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        //
    }

    public function pinjam(Request $request) {
        // Cek apakah buku sudah dipinjam sebelumnya oleh pengguna yang sama
        $cekBuku = Peminjam::where('user_id', auth()->user()->id)
                            ->where('post_id', $request->post_id)
                            ->exists();
    
        // Jika buku sudah dipinjam sebelumnya, berikan pesan kesalahan
        if ($cekBuku) {
            return redirect()->back()->with('error', 'Buku sudah Anda pinjam, silahkan lihat di dashboard');
        } else {
            // Jika buku belum dipinjam sebelumnya, buat entri baru
            $validatedData['user_id'] = auth()->user()->id;
            $validatedData['post_id'] = $request->post_id;
            $validatedData['tanggal_peminjam'] = now()->toDateTimeString();
            $validatedData['tanggal_pengembalian'] = now()->addDays(5)->toDateTimeString();
            $validatedData['status_peminjaman'] = $request->peminjam;
    
            Peminjam::create($validatedData);
    
            $slug = $request->slug;
    
            return redirect("/posts/{$slug}")->with('success', 'Peminjaman berhasil');
        }
    }    
}
