<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function showLogin()
    {
        return redirect()->route('home')->with('showLoginModal', true);
    }

    public function login(Request $request)
    {
        $cred = $request->validate(['email' => 'required|email', 'password' => 'required']);

        if (! Auth::attempt($cred, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Email atau kata sandi salah.'])->onlyInput('email');
        }
        $request->session()->regenerate();

        $user = Auth::user();
        if ($user->role === 'anggota' && optional($user->member)->status !== 'aktif') {
            Auth::logout();

            return back()->withErrors(['email' => 'Akun Anda belum diaktifkan oleh pengurus.'])->onlyInput('email');
        }

        return redirect()->route($user->isPengurus() ? 'admin.dashboard' : 'member.dashboard');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    // Pendaftaran anggota baru -> status "pending" sampai disetujui pengurus
    public function register(Request $request)
    {
        $data = $request->validate([
            'nama_lengkap' => 'required|string|max:150',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'alamat' => 'required|string',
            'no_whatsapp' => ['required', 'regex:/^(\+62|62|0)8[0-9]{8,12}$/'],
            'tanggal_lahir' => 'required|date|before:today',
            'tempat_lahir' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:laki_laki,perempuan',
            'minat_seni' => 'required|in:tari,tabuh,tembang,seni_rupa,lainnya',
            'alasan_bergabung' => 'required|string|max:2000',
            'persetujuan_aturan' => 'accepted',
            'persetujuan_data_pribadi' => 'accepted',
        ], ['no_whatsapp.regex' => 'Format nomor WhatsApp tidak valid.']);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['nama_lengkap'], 'email' => $data['email'],
                'password' => $data['password'], 'role' => 'anggota',
            ]);
            Member::create([
                'user_id' => $user->id, 'nama_lengkap' => $data['nama_lengkap'],
                'alamat' => $data['alamat'], 'no_whatsapp' => $data['no_whatsapp'],
                'tanggal_lahir' => $data['tanggal_lahir'], 'tempat_lahir' => $data['tempat_lahir'],
                'jenis_kelamin' => $data['jenis_kelamin'],
                'minat_seni' => $data['minat_seni'], 'alasan_bergabung' => $data['alasan_bergabung'],
                'persetujuan_aturan' => true, 'persetujuan_data_pribadi' => true,
                'status' => 'pending',
            ]);
        });

        return redirect()->route('login')->with('status', 'Pendaftaran berhasil. Mohon tunggu persetujuan pengurus.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
