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
            'activities' => Activity::withCount([
                'attendances as hadir_count' => fn ($q) => $q->where('status', 'hadir')->where('dicatat_pengurus', true),
                'attendances as izin_anggota_count' => fn ($q) => $q->where('izin_dari_anggota', true),
            ])
                ->orderByDesc('tanggal')->paginate(12),
        ]);
    }

    public function availability()
    {
        $hariMingguan = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'];
        $anggotaAktif = Member::where('status', 'aktif')->with('trainingAvailabilities.member')->orderBy('nama_lengkap')->get();
        $sudahMengisi = $anggotaAktif->filter(fn (Member $member) => $member->trainingAvailabilities->isNotEmpty())->values();
        $belumMengisi = $anggotaAktif->filter(fn (Member $member) => $member->trainingAvailabilities->isEmpty())->values();

        $rekap = collect($hariMingguan)->map(function (string $namaHari, int $nomorHari) use ($sudahMengisi) {
            $isianHari = $sudahMengisi->map(fn (Member $member) => $member->trainingAvailabilities->firstWhere('hari', $nomorHari))->filter()->values();
            $bisa = $isianHari->where('bisa', true)->values();
            $tidakBisa = $isianHari->where('bisa', false)->values();

            return [
                'nomor' => $nomorHari,
                'nama' => $namaHari,
                'jumlahBisa' => $bisa->count(),
                'jumlahTidakBisa' => $tidakBisa->count(),
                'persentase' => $sudahMengisi->isEmpty() ? 0 : round($bisa->count() / $sudahMengisi->count() * 100),
                'bisa' => $bisa,
                'tidakBisa' => $tidakBisa,
            ];
        })->values();

        $jumlahTerbanyak = $rekap->max('jumlahBisa') ?? 0;
        $rekap = $rekap->map(fn (array $hari) => $hari + ['palingCocok' => $jumlahTerbanyak > 0 && $hari['jumlahBisa'] === $jumlahTerbanyak]);

        return view('admin.activities.availability', compact('rekap', 'sudahMengisi', 'belumMengisi'));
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
            'current' => $activity->attendances()->get()->keyBy('member_id'),
        ]);
    }

    public function saveAttendance(Request $request, Activity $activity)
    {
        $data = $request->validate([
            'status' => 'required|array',
            'status.*' => 'in:hadir,izin,alpa',
        ]);

        $validIds = Member::where('status', 'aktif')->whereIn('id', array_keys($data['status']))->pluck('id');
        $existingAttendances = $activity->attendances()->whereIn('member_id', $validIds)->get()->keyBy('member_id');
        foreach ($validIds as $memberId) {
            $existing = $existingAttendances->get($memberId);
            $tetapIzinAnggota = $data['status'][$memberId] === 'izin'
                && $existing?->status === 'izin'
                && $existing?->izin_dari_anggota;

            Attendance::updateOrCreate(
                ['activity_id' => $activity->id, 'member_id' => $memberId],
                [
                    'status' => $data['status'][$memberId],
                    'izin_dari_anggota' => (bool) $tetapIzinAnggota,
                    'alasan_izin' => $tetapIzinAnggota ? $existing->alasan_izin : null,
                    'dicatat_pengurus' => true,
                    'hadir_dari_anggota' => false,
                ]
            );
        }

        return redirect()->route('admin.activities.index')->with('status', 'Kehadiran disimpan.');
    }
}
