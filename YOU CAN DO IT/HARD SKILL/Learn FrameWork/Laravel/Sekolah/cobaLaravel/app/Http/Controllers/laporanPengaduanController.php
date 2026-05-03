<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class laporanPengaduanController extends Controller
{
    function openPageLaporan(){
        return view('/laporanPengaduan');
    }
}
