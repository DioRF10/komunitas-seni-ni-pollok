<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Activity, Attendance, Member};
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    private function rules(): array
    {
        return [
            'judul' => 'required|string|max:150',
            'jenis' => 'required|in:latihan,kegiatan',
            'tanggal' => 'required|date',
            'waktu_mulai' => 'nullable|date_format:H:i',
            'lokasi' => 'required|string|max:150',
            'deskripsi' => 'nullable|string',
            'pengumuman' => 'nullable|string',
        ];
    }

    public function index()
    {
        return view('admin.activities.index', [
            'activities' => Activity::withCount(['attendances as hadir_count' => fn ($q) => $q->where('status', 'hadir')])
                ->orderByDesc('tanggal')->paginate(12),
        ]);
    }

    public function create() { return view('admin.activities.form', ['activity' => new Activity(['jenis' => 'latihan'])]); }

    public function store(Request $request)
    {
        Activity::create($request->validate($this->rules()));
        return redirect()->route('admin.activities.index')->with('status', 'Kegiatan ditambahkan.');
    }

    public function edit(Activity $activity) { return view('admin.activities.form', compact('activity')); }

    public function update(Request $request, Activity $activity)
    {
        $activity->update($request->validate($this->rules()));
        return redirect()->route('admin.activities.index')->with('status', 'Kegiatan diperbarui.');
    }

    public function destroy(Activity $activity)
    {
        $activity->delete();
        return back()->with('status', 'Kegiatan dihapus.');
    }

    public function attendance(Activity $activity)
    {
        return view('admin.activities.attendance', [
            'activity' => $activity,
            'members' => Member::where('status', 'aktif')->orderBy('nama_lengkap')->get(),
            'current' => $activity->attendances()->pluck('status', 'member_id'),
        ]);
    }

    public function saveAttendance(Request $request, Activity $activity)
    {
        $data = $request->validate([
            'status' => 'required|array',
            'status.*' => 'in:hadir,izin,alpa',
        ]);

        $validIds = Member::whereIn('id', array_keys($data['status']))->pluck('id');
        foreach ($validIds as $memberId) {
            Attendance::updateOrCreate(
                ['activity_id' => $activity->id, 'member_id' => $memberId],
                ['status' => $data['status'][$memberId]]
            );
        }

        return redirect()->route('admin.activities.index')->with('status', 'Kehadiran disimpan.');
    }
}
