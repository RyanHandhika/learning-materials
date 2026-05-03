<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DashboardProfilController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('dashboard.profil.index', [
            'user' => User::where('id', auth()->user()->id)->first()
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
    public function show(User $user)
    {
        //
    }
    
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        // dd($user);
        return view('dashboard.profil.edit', [
            // 'user' => $user
            'user' => User::where('id', auth()->user()->id)->first()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $rules = [
            'foto' => 'image|file|max:1024',
            'name' => 'required|string|max:255',
            'tentang' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'jenisKelamin' => 'required|string|max:255',
            'status' => 'required|string|max:255',
            'akunMedsos' => 'required|string|max:255'
        ];

        $validatedData = $request->validate($rules);

        // if($request->file('foto')) {
        //     if($request->oldImage) {
        //         Storage::delete($request->oldImage);
        //     }
        //     $validatedData['foto'] = $request->file('foto')->store('profil-images');
        // }
        if ($request->hasFile('foto')) {
            $validatedData['foto'] = $request->file('foto')->storeAs('img', $request->file('foto')->getClientOriginalName(), 'public');
        }

        User::where('name', User::where('id', auth()->user()->id)->first()->name)->update($validatedData);

        return redirect('/dashboard/profil')->with('success', 'Profil berhasil di perbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        //
    }
}
