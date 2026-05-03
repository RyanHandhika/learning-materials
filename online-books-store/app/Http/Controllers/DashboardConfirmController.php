<?php

namespace App\Http\Controllers;

use App\Models\Peminjam;
use App\Models\Post;
use Illuminate\Http\Request;

class DashboardConfirmController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $keyword = $request->input('keyword');

        $peminjam = Peminjam::select('peminjams.*')
            ->join('users', 'peminjams.user_id', '=', 'users.id')
            ->where('users.name', 'like', "%$keyword%")
            ->get();

        return view('dashboard.confirm.index', compact('peminjam', 'keyword'));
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Peminjam $peminjam)
    {
        //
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
    public function update(Request $request, Peminjam $peminjam, $id)
    {
        $validatedData['status_peminjaman'] = "terpinjam";

        $peminjam = Peminjam::findOrFail($id);

        // Kurangi stok buku
        $post = Post::findOrFail($peminjam->post_id);
        $post->stok -= 1;
        $post->save();

        // Update status peminjaman
        $peminjam->update($validatedData);

        return redirect('/dashboard/confirm')->with('success', 'Buku berhasil dikonfirmasi');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Peminjam $peminjam)
    {
        //
    }
}
