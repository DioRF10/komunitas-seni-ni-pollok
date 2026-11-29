<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MemberController extends Controller
{
    private const WA = ['required', 'regex:/^(\+62|62|0)8[0-9]{8,12}$/'];

    public function index(Request $request)
    {
        $members = Member::with('user')
            ->withCount(['attendances as hadir_count' => fn ($q) => $q->where('status', 'hadir')])
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('nama_lengkap', 'like', "%$s%")->orWhere('no_whatsapp', 'like', "%$s%")))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->orderByRaw("CASE status WHEN 'pending' THEN 0 ELSE 1 END")
            ->orderBy('nama_lengkap')
            ->paginate(15)->withQueryString();

        return view('admin.members.index', compact('members'));
    }

    public function create()
    {
        return view('admin.members.form', ['member' => new Member(['status' => 'aktif'])]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_lengkap' => 'required|string|max:150',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'alamat' => 'required|string',
            'no_whatsapp' => self::WA,
            'tanggal_lahir' => 'required|date|before:today',
            'tempat_lahir' => 'nullable|string|max:100',
            'jenis_kelamin' => 'nullable|in:laki_laki,perempuan',
            'minat_seni' => 'nullable|string|max:100',
            'alasan_bergabung' => 'nullable|string|max:2000',
            'status' => 'required|in:pending,aktif,nonaktif',
        ]);

        DB::transaction(function () use ($data) {
            $user = User::create(['name' => $data['nama_lengkap'], 'email' => $data['email'], 'password' => $data['password'], 'role' => 'anggota']);
            Member::create(collect($data)->except(['email', 'password'])->all() + ['user_id' => $user->id]);
        });

        return redirect()->route('admin.members.index')->with('status', 'Anggota berhasil ditambahkan.');
    }

    public function edit(Member $member)
    {
        return view('admin.members.form', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $data = $request->validate([
            'nama_lengkap' => 'required|string|max:150',
            'alamat' => 'required|string',
            'no_whatsapp' => self::WA,
            'tanggal_lahir' => 'required|date|before:today',
            'tempat_lahir' => 'nullable|string|max:100',
            'jenis_kelamin' => 'nullable|in:laki_laki,perempuan',
            'minat_seni' => 'nullable|string|max:100',
            'alasan_bergabung' => 'nullable|string|max:2000',
            'status' => 'required|in:pending,aktif,nonaktif',
        ]);

        $member->update($data);
        $member->user?->update(['name' => $data['nama_lengkap']]);

        return redirect()->route('admin.members.index')->with('status', 'Data anggota diperbarui.');
    }

    public function destroy(Member $member)
    {
        DB::transaction(function () use ($member) {
            $user = $member->user;
            $member->delete();
            $user?->delete();
        });

        return back()->with('status', 'Anggota dihapus.');
    }

    public function approve(Member $member)
    {
        $member->update(['status' => 'aktif']);

        return back()->with('status', "Pendaftaran {$member->nama_lengkap} disetujui.");
    }

    public function reject(Member $member)
    {
        abort_unless($member->status === 'pending', 422);

        return $this->destroy($member)->with('status', 'Pendaftaran ditolak dan data dihapus.');
    }
}
