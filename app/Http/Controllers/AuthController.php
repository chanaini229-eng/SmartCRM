<?php

namespace App\Http\Controllers;

use App\Models\Bisnis;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    // Menampilkan halaman register
    public function formRegister()
    {
        return view('auth.register');
    }

    // Memproses pendaftaran akun dan bisnis
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'nama_bisnis' => 'required|string|max:255',
            'jenis_bisnis' => 'required|string|max:100',
            'alamat' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($data) {

            // Membuat akun pemilik bisnis
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
            ]);

            // Membuat slug bisnis
            $slugDasar = Str::slug($data['nama_bisnis']);
            $slug = $slugDasar;
            $nomor = 1;

            // Memastikan slug tidak sama dengan bisnis lain
            while (Bisnis::where('slug', $slug)->exists()) {
                $slug = $slugDasar . '-' . $nomor;
                $nomor++;
            }

            // Menyimpan data bisnis
            Bisnis::create([
                'user_id' => $user->id,
                'nama_bisnis' => $data['nama_bisnis'],
                'slug' => $slug,
                'jenis_bisnis' => $data['jenis_bisnis'],
                'alamat' => $data['alamat'] ?? null,
            ]);
        });

        // Setelah berhasil daftar, arahkan ke halaman login
        return redirect()->route('login')
            ->with('success', 'Pendaftaran berhasil! Silakan login menggunakan akun kamu.');
    }

    // Menampilkan halaman login
    public function formLogin()
    {
        return view('auth.login');
    }

    // Memproses login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {

            // Memperbarui session setelah login
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'));
        }

        // Jika login gagal
        return back()
            ->withErrors([
                'email' => 'Email atau password salah.',
            ])
            ->onlyInput('email');
    }

    // Memproses logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
