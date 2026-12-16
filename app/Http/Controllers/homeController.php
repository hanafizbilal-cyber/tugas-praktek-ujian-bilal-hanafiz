<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class homeController extends Controller
{
    public function index()
    {
        $totalSiswa = Siswa::count();
        $siswas = Siswa::latest()->take(5)->get();
        return view('index', compact('totalSiswa', 'siswas'));
    }
}