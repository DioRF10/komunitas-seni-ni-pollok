<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function showLogin()
    {
        return back()->with('showLoginModal', true);
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), ['email' => 'required|email', 'password' => 'required']);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput($request->only('email'))->with('showLoginModal', true);
        }

        $cred = $validator->validated();

        if (! Auth::attempt($cred, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Email atau kata sandi salah.'])->onlyInput('email')->with('showLoginModal', true);
        }
        $request->session()->regenerate();

        $user = Auth::user();
        if ($user->role === 'anggota' && optional($user->member)->status !== 'aktif') {
            Auth::logout();

            return back()->withErrors(['email' => 'Akun Anda belum diaktifkan oleh pengurus.'])->onlyInput('email')->with('showLoginModal', true);
        }

        return redirect()->route($user->isPengurus() ? 'admin.dashboard' : 'member.dashboard');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function checkRegistrationAvailability(Request $request)
    {
        if (! $request->expectsJson()) {
            return redirect()->route('register');
        }

        $data = $request->validate([
            'field' => 'required|in:email,no_whatsapp',
            'value' => 'required|string|max:254',
        ]);

        if ($data['field'] === 'email') {
            validator(['email' => $data['value']], ['email' => 'required|email'])->validate();
            $available = ! User::where('email', $data['value'])->exists();
        } else {
            $number = Member::normalizeWhatsapp($data['value']);
            abort_unless(preg_match('/^628[0-9]{8,12}$/', $number), 422, 'Format nomor WhatsApp tidak valid.');
            $available = ! Member::where('no_whatsapp', $number)->exists();
        }

        return response()->json(['available' => $available]);
    }

    public function registrationStatus(Member $member)
    {
        return view('auth.registration-status', compact('member'));
    }

    // Pendaftaran anggota baru -> status "pending" sampai disetujui pengurus
    public function register(Request $request)
    {
        $request->merge(['no_whatsapp' => Member::normalizeWhatsapp((string) $request->input('no_whatsapp'))]);

        $data = $request->validate([
            'nama_lengkap' => 'required|string|max:150',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'alamat' => 'required|string',
            'no_whatsapp' => ['required', 'regex:/^628[0-9]{8,12}$/', 'unique:members,no_whatsapp'],
            'tanggal_lahir' => 'required|date|before:today',
            'tempat_lahir' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:laki_laki,perempuan',
            'minat_seni' => 'required|in:tari,tabuh,tembang,seni_rupa,lainnya',
            'alasan_bergabung' => 'required|string|max:2000',
            'persetujuan_aturan' => 'accepted',
            'persetujuan_data_pribadi' => 'accepted',
        ], [
            'no_whatsapp.regex' => 'Format nomor WhatsApp tidak valid.',
            'no_whatsapp.unique' => 'Nomor WhatsApp ini sudah digunakan untuk pendaftaran anggota.',
            'password.confirmed' => 'Kata sandi dan ulangi kata sandi harus sama.',
        ]);

        $member = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['nama_lengkap'], 'email' => $data['email'],
                'password' => $data['password'], 'role' => 'anggota',
            ]);

            return Member::create([
                'user_id' => $user->id, 'nama_lengkap' => $data['nama_lengkap'],
                'alamat' => $data['alamat'], 'no_whatsapp' => $data['no_whatsapp'],
                'tanggal_lahir' => $data['tanggal_lahir'], 'tempat_lahir' => $data['tempat_lahir'],
                'jenis_kelamin' => $data['jenis_kelamin'],
                'minat_seni' => $data['minat_seni'], 'alasan_bergabung' => $data['alasan_bergabung'],
                'persetujuan_aturan' => true, 'persetujuan_data_pribadi' => true,
                'status' => 'pending',
            ]);
        });

        $statusUrl = URL::temporarySignedRoute('register.status', now()->addDays(7), ['member' => $member]);

        return redirect($statusUrl);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
