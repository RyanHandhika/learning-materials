<?php

namespace App\Http\Controllers;

use App\Models\ulasanAplikasi;
use Illuminate\Http\Request;

class UlasanAplikasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('ulasanAplikasi');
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
        ulasanAplikasi::create([
            'user_id' => $request->user_id,
            'ulasanAplikasi' => $request->ulasan,
            'ratingAplikasi' => $request->rating,
        ]);
        return redirect('/');
    }

    /**
     * Display the specified resource.
     */
    public function show(ulasanAplikasi $ulasanAplikasi)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ulasanAplikasi $ulasanAplikasi)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ulasanAplikasi $ulasanAplikasi)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ulasanAplikasi $ulasanAplikasi)
    {
        //
    }
}
