<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class RegisterController extends Controller
{
    public function index() {
        return view('register.index', [
            'title' => 'Register',
            'active' => 'register'
        ]);
    }

    public function store(Request $request) {
        $validatedData = $request->validate([
            'name' => 'required|max:255',
            'username' => 'required|min:5|max:255|unique:users',
            'email' => 'required|email:dns|unique:users',
            'password' =>'required|min:5|max:255'
        ]);

        User::create($validatedData);

        

        return redirect('/login')->with('success', 'Registerasi berhasil dilakukan, silahkan login');
    }

    public function indexAdmin() {
        return view('register.registerAdmin', [
            'title' => 'Register',
            'active' => 'register'
        ]);
    }

    public function storeAdmin(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|max:255',
            'username' => 'required|min:5|max:255|unique:users',
            'email' => 'required|email:dns|unique:users',
            'password' =>'required|min:5|max:255',
        ]);
        
        $validatedData['privilage'] = "admin";

        User::create($validatedData);

        return redirect('/login')->with('success', 'Registerasi berhasil dilakukan, silahkan login');
    }
}
