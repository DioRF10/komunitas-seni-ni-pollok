<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Event, Member};
use Illuminate\Http\Request;

class EventController extends Controller
{
    private function rules(): array
    {
        return [
            'nama' => 'required|string|max:150',
            'tanggal' => 'required|date',
            'lokasi' => 'required|string|max:150',
            'jenis_penampilan' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:rencana,berlangsung,selesai,batal',
            'member_ids' => 'nullable|array',
            'member_ids.*' => 'exists:members,id',
        ];
    }

    public function index() { return view('admin.events.index', ['events' => Event::withCount('members')->orderByDesc('tanggal')->paginate(12)]); }

    public function create() { return view('admin.events.form', ['event' => new Event(['status' => 'rencana']), 'members' => $this->members(), 'terpilih' => []]); }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $event = Event::create(collect($data)->except('member_ids')->all());
        $event->members()->sync($data['member_ids'] ?? []);
        return redirect()->route('admin.events.index')->with('status', 'Acara ditambahkan.');
    }

    public function edit(Event $event)
    {
        return view('admin.events.form', ['event' => $event, 'members' => $this->members(), 'terpilih' => $event->members()->pluck('members.id')->all()]);
    }

    public function update(Request $request, Event $event)
    {
        $data = $request->validate($this->rules());
        $event->update(collect($data)->except('member_ids')->all());
        $event->members()->sync($data['member_ids'] ?? []);
        return redirect()->route('admin.events.index')->with('status', 'Acara diperbarui.');
    }

    public function destroy(Event $event)
    {
        $event->delete();
        return back()->with('status', 'Acara dihapus.');
    }

    private function members() { return Member::where('status', 'aktif')->orderBy('nama_lengkap')->get(['id', 'nama_lengkap']); }
}
