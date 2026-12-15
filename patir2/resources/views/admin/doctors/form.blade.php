<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#10183f">
    <title>{{ $heading }} | Wijaya Farma</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="beranda-page admin-doctor-form-page">
    @php
        $legacyDoctorPhotos = [
            'Ir. Dr. Syarif' => 'dr-syarif.png',
            'Dr. Jon D Ojan' => 'dr-jon.png',
            'Dr. Fatir D H' => 'dr-fatir.png',
        ];
        $photoUrl = $doctor->doctor_photo_path
            ? asset($doctor->doctor_photo_path)
            : (isset($legacyDoctorPhotos[$doctor->name]) ? asset('images/konsultasi/'.$legacyDoctorPhotos[$doctor->name]) : null);
    @endphp
    <div class="beranda-screen admin-doctor-form-screen">
        <header class="history-header admin-doctor-form-header">
            <div class="status-bar" aria-label="Waktu 9:41">
                <span>9:41</span>
                <span class="status-icons" aria-hidden="true">
                    <svg class="signal-icon" viewBox="0 0 24 16"><path d="M2 12h3v3H2zm5-4h3v7H7zm5-4h3v11h-3zm5-3h3v14h-3z" /></svg>
                    <svg class="wifi-icon" viewBox="0 0 20 16"><path d="M1 5a13 13 0 0 1 18 0M4.5 8.5a8 8 0 0 1 11 0M8 12a3 3 0 0 1 4 0" /><circle cx="10" cy="14" r=".8" /></svg>
                    <svg class="battery-icon" viewBox="0 0 28 16"><rect x="1" y="1.5" width="23" height="13" rx="3.5" /><path d="M26 5.5v5" /></svg>
                </span>
            </div>
            <a class="admin-doctor-back" href="{{ route('admin.doctors.index') }}" aria-label="Kembali ke Kelola Dokter">‹</a>
            <h1>{{ $heading }}</h1>
        </header>

        <main class="admin-doctor-form-content">
            <form class="admin-doctor-form-card" action="{{ $doctor->exists ? route('admin.doctors.update', $doctor) : route('admin.doctors.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                @if ($doctor->exists)
                    @method('PATCH')
                @endif

                @if ($errors->any())
                    <div class="admin-doctor-errors" role="alert">
                        @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                    </div>
                @endif

                <label class="admin-doctor-photo-picker" for="doctor-photo">
                    <span class="admin-doctor-photo-preview" id="doctor-photo-preview">
                        @if ($photoUrl)
                            <img src="{{ $photoUrl }}" alt="Foto {{ $doctor->name }}">
                        @else
                            <svg viewBox="0 0 48 48" aria-hidden="true"><circle cx="20" cy="14" r="7"/><path d="M6 39a14 14 0 0 1 28 0M37 10v12M31 16h12"/></svg>
                            <span>foto profil</span>
                        @endif
                    </span>
                    <span class="visually-hidden">Pilih foto profil dokter</span>
                </label>
                <input class="visually-hidden" id="doctor-photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp">

                <div class="admin-doctor-form-fields">
                    <label for="doctor-name">Nama Dokter</label>
                    <input id="doctor-name" name="name" type="text" maxlength="120" value="{{ old('name', $doctor->name) }}" autocomplete="name" required>

                    <label for="doctor-specialty">Spesialisasi</label>
                    <input id="doctor-specialty" name="doctor_specialty" type="text" maxlength="120" value="{{ old('doctor_specialty', $doctor->doctor_specialty ?: 'Dokter Umum') }}" required>

                    <h2>Akun dokter</h2>
                    <label for="doctor-email">Email</label>
                    <input id="doctor-email" name="email" type="email" maxlength="255" value="{{ old('email', $doctor->email) }}" autocomplete="email" required>

                    <label for="doctor-password">{{ $doctor->exists ? 'Password baru (opsional)' : 'Password awal' }}</label>
                    <input id="doctor-password" name="password" type="password" minlength="8" autocomplete="new-password" @required(! $doctor->exists)>

                    <label for="doctor-password-confirmation">{{ $doctor->exists ? 'Konfirmasi password baru' : 'Konfirmasi password' }}</label>
                    <input id="doctor-password-confirmation" name="password_confirmation" type="password" minlength="8" autocomplete="new-password" @required(! $doctor->exists)>
                </div>

                <div class="admin-doctor-form-actions">
                    <a href="{{ route('admin.doctors.index') }}">Batal</a>
                    <button type="submit">{{ $doctor->exists ? 'Update' : 'Tambah' }}</button>
                </div>
            </form>
        </main>
    </div>

    <script>
        const photoInput = document.querySelector('#doctor-photo');
        const photoPreview = document.querySelector('#doctor-photo-preview');
        photoInput.addEventListener('change', () => {
            const file = photoInput.files?.[0];
            if (!file) return;
            const image = document.createElement('img');
            image.alt = 'Pratinjau foto dokter';
            image.src = URL.createObjectURL(file);
            photoPreview.replaceChildren(image);
        });
    </script>
</body>
</html>
