<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\koleksiPribadi;
use Illuminate\Http\Request;

class DashboardFavorite extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('dashboard.bukuFavorit.index', [
            'koleksiPribadi' => koleksiPribadi::with('post.category')->where('user_id', auth()->user()->id)->get()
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(koleksiPribadi $koleksiPribadi)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(koleksiPribadi $koleksiPribadi)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, koleksiPribadi $koleksiPribadi)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(koleksiPribadi $koleksiPribadi)
    {
        //
    }
}
