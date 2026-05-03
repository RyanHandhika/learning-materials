<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class DashboardTambahPetugasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $keyword = $request->input('keyword');
        
        if ($keyword) {
            $users = User::where('name', 'like', "%$keyword%")->get();
        } else {
            $users = User::where("privilage", "petugas")->get();
        }
        return view('dashboard.TambahPetugas.index', compact('users', 'keyword'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.TambahPetugas.create', [
            'users' => User::where("privilage", "petugas")->get()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|max:255',
            'username' => 'required|min:5|max:255|unique:users',
            'email' => 'required|email:dns|unique:users',
            'password' =>'required|min:5|max:255',
        ]);
        
        $validatedData['privilage'] = "petugas";

        User::create($validatedData);

        return redirect('/dashboard/tambahPetugas')->with('success', 'Petugas berhasil ditambahkan');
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->destroy($user->id);
        return redirect('/dashboard/tambahPetugas')->with('success', 'Petugas berhasil dihapus');
    }
}
