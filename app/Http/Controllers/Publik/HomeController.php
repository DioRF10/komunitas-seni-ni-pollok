<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Documentation;
use App\Models\Event;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('publik.home', [
            'acara' => Event::orderByDesc('tanggal')->take(3)->get(),
            'dokumentasi' => Documentation::where('publik', true)->latest()->take(4)->get(),
        ]);
    }

    public function events(Request $request)
    {
        $sort = $request->validate(['urut' => 'nullable|in:terbaru,terlama'])['urut'] ?? 'terbaru';
        $upcomingEvent = Event::whereIn('status', ['rencana', 'berlangsung'])
            ->whereDate('tanggal', '>=', today())
            ->orderBy('tanggal')
            ->first();

        return view('publik.events', [
            'events' => Event::orderBy('tanggal', $sort === 'terlama' ? 'asc' : 'desc')->paginate(6)->withQueryString(),
            'upcomingEvent' => $upcomingEvent,
            'sort' => $sort,
        ]);
    }

    public function galeri(Request $request)
    {
        $rules = [
            'tanggal' => 'nullable|date',
            'dari' => 'nullable|date',
            'sampai' => 'nullable|date',
            'q' => 'nullable|string|max:100',
            'tipe' => 'nullable|in:foto,video',
        ];

        if ($request->filled('dari') && $request->filled('sampai')) {
            $rules['sampai'] .= '|after_or_equal:dari';
        }

        $filters = $request->validate($rules, [
            'sampai.after_or_equal' => 'Tanggal sampai harus sama atau setelah tanggal dari.',
        ]);

        $items = Documentation::where('publik', true)
            ->when($filters['q'] ?? null, fn ($query, $term) => $query->where(function ($query) use ($term) {
                $query->where('judul', 'like', "%{$term}%");
            }))
            ->when($filters['tipe'] ?? null, fn ($query, $type) => $query->where('tipe', $type))
            ->when($filters['tanggal'] ?? null, fn ($query, $date) => $query->whereDate('created_at', $date))
            ->when($filters['dari'] ?? null, fn ($query, $date) => $query->whereDate('created_at', '>=', $date))
            ->when($filters['sampai'] ?? null, fn ($query, $date) => $query->whereDate('created_at', '<=', $date))
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('publik.galeri', [
            'items' => $items,
            'tanggal' => $filters['tanggal'] ?? null,
            'dari' => $filters['dari'] ?? null,
            'sampai' => $filters['sampai'] ?? null,
            'q' => $filters['q'] ?? null,
            'tipe' => $filters['tipe'] ?? null,
        ]);
    }
}
