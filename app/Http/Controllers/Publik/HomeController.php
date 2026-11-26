<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\{Documentation, Event, Workshop};

class HomeController extends Controller
{
    public function index()
    {
        // "Kegiatan Kami" di beranda hanya memuat informasi publik: workshop dan acara/penampilan
        $foto = fn (string $kolom, int $id) => Documentation::where('publik', true)->where('tipe', 'foto')
            ->where($kolom, $id)->latest()->first()?->url;

        $workshops = Workshop::where('status', 'dibuka')->whereDate('tanggal', '>=', today())
            ->orderBy('tanggal')->take(3)->get()
            ->map(fn ($w) => ['judul' => $w->judul, 'tanggal' => $w->tanggal, 'url' => route('workshop.show', $w), 'gambar' => $foto('workshop_id', $w->id)]);

        $events = Event::orderByDesc('tanggal')->take(3)->get()
            ->map(fn ($e) => ['judul' => $e->nama, 'tanggal' => $e->tanggal, 'url' => route('events.index'), 'gambar' => $foto('event_id', $e->id)]);

        return view('publik.home', [
            'kegiatan' => $workshops->concat($events)->sortByDesc('tanggal')->take(3)->values(),
        ]);
    }

    public function events() { return view('publik.events', ['events' => Event::orderByDesc('tanggal')->paginate(9)]); }

    public function galeri() { return view('publik.galeri', ['items' => Documentation::where('publik', true)->latest()->paginate(12)]); }
}