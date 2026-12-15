<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function login(): View { return view('auth.login'); }
    public function register(): View { return view('auth.register'); }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Email atau password tidak valid.'])->onlyInput('email');
        }

        if (in_array($request->user()->role, ['doctor', 'dokter'], true) && ! $request->user()->doctor_is_active) {
            Auth::logout();

            return back()->withErrors(['email' => 'Akun dokter ini sudah tidak aktif.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        if ($request->user()->role === 'admin') {
            return redirect()->route('admin.toko');
        }
        if (in_array($request->user()->role, ['doctor', 'dokter'], true)) {
            return redirect()->route('doctor.consultations.index');
        }

        return redirect()->intended(route('beranda'));
    }

    public function registerClient(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $client = new User($data);
        $client->role = 'user';
        $client->save();

        return redirect()->route('login')->with('status', 'Akun berhasil dibuat. Silakan login untuk melanjutkan.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
