<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\ulasanAplikasi;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(){
        // return Post::select('image')->latest()->get();
        return view('home', [
            'title' => 'Home',
            'active' => 'home',
            'posts' => Post::select('image', 'title')->latest()->get(),
            'ulasanAplikasi' => ulasanAplikasi::with('user')->get()
        ]);
    }
}
