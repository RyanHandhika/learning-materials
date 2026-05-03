<?php

namespace App\Http\Controllers;

use App\Models\koleksiPribadi;
use App\Models\Peminjam;
use App\Models\Post;
use Illuminate\Http\Request;

use function Laravel\Prompts\alert;

class DashboardBukuPinjamanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('dashboard.bukuPinjaman.index', [
            'peminjam' => Peminjam::with('post.category')->where('user_id', auth()->user()->id)->get()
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
    public function store(Request $request, $id)
    {
        koleksiPribadi::create([
            'user_id' => $request->user_id,
            'post_id' => $request->post_id,
            'category_id' => $request->category_id,
            'keterangan' => $request->keterangan,
        ]);
        return redirect()->back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Peminjam $peminjam, $post_id)
    {
        return view('dashboard.bukuPinjaman.show', [
            'peminjam' => $peminjam,
            'post' => Post::findOrFail($post_id),
            'koleksiPribadi' => koleksiPribadi::where('user_id', auth()->user()->id)->where('post_id', $post_id)->first()
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Peminjam $peminjam)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Peminjam $peminjam)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        $peminjam = Peminjam::findOrFail($id);
        $peminjam->destroy($peminjam->id);
        return redirect('/dashboard/bukuPinjaman')->with('success', 'Book has been cancled!');
    }
    
    public function buktiPeminjaman($id) {
        $peminjam = Peminjam::findOrFail($id);
        return view('dashboard.bukuPinjaman.buktiPeminjaman', [
            'peminjam' => Peminjam::with('post')->where('id', $peminjam->id)->get(),
            'pinjam' => Peminjam::findOrFail($id)
        ]);
    }

    public function hapusFavorite($id) {
        $koleksiPribadi = koleksiPribadi::findOrFail($id);
        $koleksiPribadi->delete();
        return back();
    }
}