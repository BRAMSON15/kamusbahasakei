<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kata;
use App\Models\Kategori;
use App\Models\User;

class HomeController extends Controller
{
    /**
     * Show the home page
     */
    public function index()
    {
        $data = [
            'totalKata' => Kata::active()->count(),
            'totalKategori' => Kategori::active()->count(),
            'totalPengguna' => User::count(),
            'kataPopuler' => Kata::active()->popular(6)->with('kategori')->get(),
            'kategoris' => Kategori::active()->ordered()->take(8)->get(),
        ];

        return view('home.index', $data);
    }

    /**
     * Show beranda page
     */
    public function beranda()
    {
        $data = [
            'totalKata' => Kata::active()->count(),
            'totalKategori' => Kategori::active()->count(),
            'totalPengguna' => User::count(),
            'kataPopuler' => Kata::active()->popular(6)->with('kategori')->get(),
            'kategoris' => Kategori::active()->ordered()->take(8)->get(),
        ];

        return view('beranda.kamusberanda', $data);
    }
}