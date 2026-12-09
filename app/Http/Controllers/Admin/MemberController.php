<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\MemberRegistrationDecision;
use App\Models\Member;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Throwable;

class MemberController extends Controller
{
    private const WA = ['required', 'regex:/^(\+62|62|0)8[0-9]{8,12}$/'];

    public function index(Request $request)
    {
        $members = Member::with('user')
            ->withCount(['attendances as hadir_count' => fn ($q) => $q->where('status', 'hadir')->where('dicatat_pengurus', true)])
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
        $request->merge(['no_whatsapp' => Member::normalizeWhatsapp((string) $request->input('no_whatsapp'))]);

        $data = $request->validate([
            'nama_lengkap' => 'required|string|max:150',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'alamat' => 'required|string',
            'no_whatsapp' => [...self::WA, 'unique:members,no_whatsapp'],
            'tanggal_lahir' => 'required|date|before:today',
            'tempat_lahir' => 'nullable|string|max:100',
            'jenis_kelamin' => 'nullable|in:laki_laki,perempuan',
            'minat_seni' => 'nullable|string|max:100',
            'alasan_bergabung' => 'nullable|string|max:2000',
            'status' => 'required|in:pending,aktif,nonaktif,ditolak',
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
        $request->merge(['no_whatsapp' => Member::normalizeWhatsapp((string) $request->input('no_whatsapp'))]);

        $data = $request->validate([
            'nama_lengkap' => 'required|string|max:150',
            'alamat' => 'required|string',
            'no_whatsapp' => [...self::WA, Rule::unique('members', 'no_whatsapp')->ignore($member->id)],
            'tanggal_lahir' => 'required|date|before:today',
            'tempat_lahir' => 'nullable|string|max:100',
            'jenis_kelamin' => 'nullable|in:laki_laki,perempuan',
            'minat_seni' => 'nullable|string|max:100',
            'alasan_bergabung' => 'nullable|string|max:2000',
            'status' => 'required|in:pending,aktif,nonaktif,ditolak',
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
        abort_unless($member->status === 'pending', 422);

        $member->update(['status' => 'aktif']);
        $emailStatus = $this->sendRegistrationDecision($member, true);

        return back()->with('status', "Pendaftaran {$member->nama_lengkap} disetujui. {$emailStatus}");
    }

    public function reject(Member $member)
    {
        abort_unless($member->status === 'pending', 422);

        $member->update(['status' => 'ditolak']);
        $emailStatus = $this->sendRegistrationDecision($member, false);

        return back()->with('status', "Pendaftaran {$member->nama_lengkap} ditolak. {$emailStatus}");
    }

    private function sendRegistrationDecision(Member $member, bool $accepted): string
    {
        $email = $member->user?->email;

        if (! $email) {
            return 'Email pendaftar tidak tersedia.';
        }

        try {
            Mail::to($email)->send(new MemberRegistrationDecision($member, $accepted));
        } catch (Throwable $exception) {
            report($exception);

            return 'Email tidak terkirim. Periksa konfigurasi mail aplikasi.';
        }

        if (config('mail.default') === 'log') {
            return 'Mailer masih menggunakan log; email belum dikirim ke pendaftar.';
        }

        return "Notifikasi email dikirim ke {$email}.";
    }
}
