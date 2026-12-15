<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#10183f">
    <title>Edit Profil Admin | Wijaya Farma</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="beranda-page admin-profile-page">
    <div class="beranda-screen admin-profile-screen">
        <header class="admin-profile-header">
            <div class="status-bar" aria-label="Waktu 9:41">
                <span>9:41</span>
                <span class="status-icons" aria-hidden="true">
                    <svg class="signal-icon" viewBox="0 0 24 16"><path d="M2 12h3v3H2zm5-4h3v7H7zm5-4h3v11h-3zm5-3h3v14h-3z" /></svg>
                    <svg class="wifi-icon" viewBox="0 0 20 16"><path d="M1 5a13 13 0 0 1 18 0M4.5 8.5a8 8 0 0 1 11 0M8 12a3 3 0 0 1 4 0" /><circle cx="10" cy="14" r=".8" /></svg>
                    <svg class="battery-icon" viewBox="0 0 28 16"><rect x="1" y="1.5" width="23" height="13" rx="3.5" /><path d="M26 5.5v5" /></svg>
                </span>
            </div>
            <h1>Profil Admin</h1>
        </header>

        <main class="admin-profile-content">
            @if (session('status'))
                <p class="admin-profile-flash" role="status">{{ session('status') }}</p>
            @endif

            <section class="admin-profile-card" aria-labelledby="admin-profile-heading">
                <div class="admin-profile-identity">
                    <div class="admin-profile-avatar" aria-hidden="true">{{ collect(explode(' ', trim($admin->name)))->filter()->take(2)->map(fn ($part) => mb_substr($part, 0, 1))->join('') }}</div>
                    <div><h2 id="admin-profile-heading">Informasi Akun</h2><p>Perbarui informasi profil admin Anda.</p></div>
                </div>

                <form action="{{ route('admin.profile.update') }}" method="POST" autocomplete="on" novalidate>
                    @csrf
                    @method('PATCH')
                    <div class="admin-profile-fields">
                        <div class="admin-profile-field">
                            <label for="admin-name">Nama lengkap</label>
                            <input id="admin-name" name="name" type="text" maxlength="120" autocomplete="name" value="{{ old('name', $admin->name) }}" required>
                            @error('name')<span class="admin-profile-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="admin-profile-field">
                            <label for="admin-email">Alamat email</label>
                            <input id="admin-email" name="email" type="email" maxlength="255" autocomplete="email" value="{{ old('email', $admin->email) }}" required>
                            @error('email')<span class="admin-profile-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="admin-profile-field">
                            <label for="admin-phone">Nomor telepon <span>Opsional</span></label>
                            <input id="admin-phone" name="phone" type="tel" maxlength="30" autocomplete="tel" value="{{ old('phone', $admin->phone) }}" placeholder="Masukkan nomor telepon">
                            @error('phone')<span class="admin-profile-error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="admin-profile-password-section">
                        <div class="admin-profile-section-heading"><h2>Ubah Password</h2><p>Kosongkan jika tidak ingin mengganti password.</p></div>
                        <div class="admin-profile-fields">
                            <div class="admin-profile-field">
                                <label for="admin-current-password">Password saat ini</label>
                                <input id="admin-current-password" name="current_password" type="password" autocomplete="current-password">
                                @error('current_password')<span class="admin-profile-error">{{ $message }}</span>@enderror
                            </div>
                            <div class="admin-profile-field">
                                <label for="admin-password">Password baru</label>
                                <input id="admin-password" name="password" type="password" autocomplete="new-password">
                                @error('password')<span class="admin-profile-error">{{ $message }}</span>@enderror
                            </div>
                            <div class="admin-profile-field">
                                <label for="admin-password-confirmation">Konfirmasi password baru</label>
                                <input id="admin-password-confirmation" name="password_confirmation" type="password" autocomplete="new-password">
                            </div>
                        </div>
                    </div>

                    <button class="admin-profile-save" type="submit">Simpan perubahan</button>
                </form>
            </section>

            <section class="admin-profile-logout-card" aria-label="Keluar dari akun">
                <div><h2>Keluar dari akun?</h2><p>Sesi admin akan diakhiri pada perangkat ini.</p></div>
                <form action="{{ route('logout') }}" method="POST" id="admin-logout-form">@csrf<button type="submit" class="admin-profile-logout"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 4H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h5M14 8l5 4-5 4M8 12h11" /></svg><span>Log out</span></button></form>
            </section>
        </main>

        @include('admin.partials.navigation', ['active' => 'profile'])
    </div>
</body>
</html>
