<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\{Documentation, Event};

class HomeController extends Controller
{
    public function index()
    {
        return view('publik.home', [
            'acara' => Event::orderByDesc('tanggal')->take(3)->get(),
            'dokumentasi' => Documentation::where('publik', true)->latest()->take(4)->get(),
        ]);
    }

    public function events() { return view('publik.events', ['events' => Event::orderByDesc('tanggal')->paginate(9)]); }

    public function galeri() { return view('publik.galeri', ['items' => Documentation::where('publik', true)->latest()->paginate(12)]); }
}
