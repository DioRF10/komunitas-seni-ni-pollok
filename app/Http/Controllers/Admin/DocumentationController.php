<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Documentation;
use App\Models\Event;
use App\Models\Workshop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentationController extends Controller
{
    private function rules(): array
    {
        return [
            'judul' => 'required|string|max:150',
            'tipe' => 'required|in:foto,video',
            'file' => 'nullable|file|mimes:mp4,webm|max:51200|prohibited_if:tipe,foto',
            'files' => 'nullable|array|max:7|prohibited_if:tipe,video',
            'files.*' => 'image|mimes:jpg,jpeg,png,webp|max:51200',
            'remove_photos' => 'nullable|array',
            'remove_photos.*' => 'string',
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

    public function create()
    {
        return view('admin.docs.form', ['doc' => new Documentation(['tipe' => 'foto', 'publik' => true])] + $this->relasi());
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        abort_unless($request->hasFile('file') || $request->hasFile('files') || ! empty($data['video_url']), 422, 'Unggah berkas atau isi tautan video.');

        if ($request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('dokumentasi', 'public');
        }
        if ($request->hasFile('files')) {
            $data['file_paths'] = array_map(fn ($file) => $file->store('dokumentasi', 'public'), $request->file('files'));
        }
        unset($data['file'], $data['files']);
        $data['publik'] = $request->boolean('publik');

        Documentation::create($data);

        return redirect()->route('admin.docs.index')->with('status', 'Dokumentasi ditambahkan.');
    }

    public function edit(Documentation $doc)
    {
        return view('admin.docs.form', ['doc' => $doc] + $this->relasi());
    }

    public function update(Request $request, Documentation $doc)
    {
        $data = $request->validate($this->rules());

        $existingPhotos = $doc->file_paths !== null ? $doc->file_paths : ($doc->file_path && $doc->tipe === 'foto' ? [$doc->file_path] : []);
        $removedPhotos = array_intersect($existingPhotos, $data['remove_photos'] ?? []);
        $remainingPhotos = array_values(array_diff($existingPhotos, $removedPhotos));
        if (count($remainingPhotos) + count($request->file('files', [])) > 7) {
            return back()->withErrors(['files' => 'Maksimal 7 foto dalam satu dokumentasi. Hapus foto lama terlebih dahulu sebelum menambah foto baru.'])->withInput();
        }

        foreach ($removedPhotos as $path) {
            Storage::disk('public')->delete($path);
        }
        if ($removedPhotos) {
            $data['file_paths'] = $remainingPhotos;
        }

        if ($request->hasFile('file')) {
            if ($doc->file_path) {
                Storage::disk('public')->delete($doc->file_path);
            }
            $data['file_path'] = $request->file('file')->store('dokumentasi', 'public');
        }
        if ($request->hasFile('files')) {
            $newPaths = array_map(fn ($file) => $file->store('dokumentasi', 'public'), $request->file('files'));
            $data['file_paths'] = array_merge($remainingPhotos, $newPaths);
        }
        unset($data['file'], $data['files'], $data['remove_photos']);
        $data['publik'] = $request->boolean('publik');

        $doc->update($data);

        return redirect()->route('admin.docs.index')->with('status', 'Dokumentasi diperbarui.');
    }

    public function destroy(Documentation $doc)
    {
        if ($doc->file_path) {
            Storage::disk('public')->delete($doc->file_path);
        }
        foreach ($doc->file_paths ?? [] as $path) {
            Storage::disk('public')->delete($path);
        }
        $doc->delete();

        return redirect()->route('admin.docs.index')->with('status', 'Dokumentasi dihapus.');
    }
}
