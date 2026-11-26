<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Activity, Documentation, Event, Workshop};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentationController extends Controller
{
    private function rules(): array
    {
        return [
            'judul' => 'required|string|max:150',
            'deskripsi' => 'nullable|string',
            'tipe' => 'required|in:foto,video',
            'file' => 'nullable|file|mimes:jpg,jpeg,png,webp,mp4,webm|max:51200',
            'video_url' => 'nullable|url|max:255',
            'activity_id' => 'nullable|exists:activities,id',
            'workshop_id' => 'nullable|exists:workshops,id',
            'event_id' => 'nullable|exists:events,id',
        ];
    }

    private function relasi(): array
    {
        return [
            'activities' => Activity::orderByDesc('tanggal')->get(['id', 'judul']),
            'workshops' => Workshop::orderByDesc('tanggal')->get(['id', 'judul']),
            'events' => Event::orderByDesc('tanggal')->get(['id', 'nama']),
        ];
    }

    public function index()
    {
        return view('admin.docs.index', ['items' => Documentation::latest()->paginate(12)]);
    }

    public function create() { return view('admin.docs.form', ['doc' => new Documentation(['tipe' => 'foto', 'publik' => true])] + $this->relasi()); }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        abort_unless($request->hasFile('file') || ! empty($data['video_url']), 422, 'Unggah berkas atau isi tautan video.');

        if ($request->hasFile('file')) $data['file_path'] = $request->file('file')->store('dokumentasi', 'public');
        unset($data['file']);
        $data['publik'] = $request->boolean('publik');

        Documentation::create($data);
        return redirect()->route('admin.docs.index')->with('status', 'Dokumentasi ditambahkan.');
    }

    public function edit(Documentation $doc) { return view('admin.docs.form', ['doc' => $doc] + $this->relasi()); }

    public function update(Request $request, Documentation $doc)
    {
        $data = $request->validate($this->rules());

        if ($request->hasFile('file')) {
            if ($doc->file_path) Storage::disk('public')->delete($doc->file_path);
            $data['file_path'] = $request->file('file')->store('dokumentasi', 'public');
        }
        unset($data['file']);
        $data['publik'] = $request->boolean('publik');

        $doc->update($data);
        return redirect()->route('admin.docs.index')->with('status', 'Dokumentasi diperbarui.');
    }

    public function destroy(Documentation $doc)
    {
        if ($doc->file_path) Storage::disk('public')->delete($doc->file_path);
        $doc->delete();
        return back()->with('status', 'Dokumentasi dihapus.');
    }
}
