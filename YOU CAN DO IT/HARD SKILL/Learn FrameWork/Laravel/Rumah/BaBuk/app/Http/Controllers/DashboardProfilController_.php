<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class DashboardProfilController extends Controller
{
    public function index() {
        return view('dashboard.profil.index', [
            'user' => User::where('id', auth()->user()->id)->first()
        ]);
    }

    public function update(Request $request, $name)
    {
        // Validate the request data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'tentang' => 'required',
            'alamat' => 'required|string|max:255',
            'jenisKelamin' => 'required|string|max:255',
            'status' => 'required|string|max:255',
            'akunMedsos' => 'required|string|max:255'
        ]);

        // Find the user by ID
        $user = User::find($name);

        // Check if the user exists
        if (!$user) {
            // Handle the case where the user is not found
            return redirect()->back()->with('error', 'User not found.');
        }

        // Update the user with the validated data
        $user->update($validatedData);

        // Redirect back with a success message
        return redirect()->back()->with('success', 'User updated successfully.');
    }
}