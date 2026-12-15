<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#10183f">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kelola Dokter | Wijaya Farma</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="beranda-page admin-doctors-page">
    @php
        $legacyDoctorPhotos = [
            'Ir. Dr. Syarif' => 'dr-syarif.png',
            'Dr. Jon D Ojan' => 'dr-jon.png',
            'Dr. Fatir D H' => 'dr-fatir.png',
        ];
    @endphp

    <div class="beranda-screen admin-doctors-screen">
        <header class="beranda-header admin-doctors-header">
            <div class="status-bar" aria-label="Waktu 9:41">
                <span>9:41</span>
                <span class="status-icons" aria-hidden="true">
                    <svg class="signal-icon" viewBox="0 0 24 16"><path d="M2 12h3v3H2zm5-4h3v7H7zm5-4h3v11h-3zm5-3h3v14h-3z" /></svg>
                    <svg class="wifi-icon" viewBox="0 0 20 16"><path d="M1 5a13 13 0 0 1 18 0M4.5 8.5a8 8 0 0 1 11 0M8 12a3 3 0 0 1 4 0" /><circle cx="10" cy="14" r=".8" /></svg>
                    <svg class="battery-icon" viewBox="0 0 28 16"><rect x="1" y="1.5" width="23" height="13" rx="3.5" /><path d="M26 5.5v5" /></svg>
                </span>
            </div>
            <h1>Kelola Dokter</h1>
        </header>

        <main class="admin-doctors-content">
            <div class="admin-doctors-toolbar">
                <form class="admin-doctor-search" action="{{ route('admin.doctors.index') }}" method="get" role="search">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="7.2"/><path d="m16.2 16.2 5 5"/></svg>
                    <label class="visually-hidden" for="doctor-search">Cari dokter</label>
                    <input id="doctor-search" name="q" type="search" placeholder="Cari Dokter" value="{{ request('q') }}" autocomplete="off">
                </form>
                <a class="admin-doctor-add" href="{{ route('admin.doctors.create') }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                    <span>Tambah Dokter</span>
                </a>
            </div>

            @if (session('status'))
                <p class="admin-doctor-status" role="status">{{ session('status') }}</p>
            @endif

            <p class="admin-doctors-count">{{ $doctors->count() }} dokter</p>
            <div class="admin-doctor-list" id="admin-doctor-list">
                @forelse ($doctors as $doctor)
                    @php
                        $photo = $doctor->doctor_photo_path
                            ? asset($doctor->doctor_photo_path)
                            : (isset($legacyDoctorPhotos[$doctor->name]) ? asset('images/konsultasi/'.$legacyDoctorPhotos[$doctor->name]) : null);
                        $specialty = $doctor->doctor_specialty ?: 'Dokter Umum';
                    @endphp
                    <article class="admin-doctor-row" data-admin-doctor data-search="{{ \Illuminate\Support\Str::lower($doctor->name.' '.$specialty) }}">
                        @if ($photo)
                            <img class="admin-doctor-photo" src="{{ $photo }}" alt="Foto {{ $doctor->name }}" loading="lazy">
                        @else
                            <span class="admin-doctor-photo admin-doctor-photo--empty" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($doctor->name, 0, 1)) }}</span>
                        @endif
                        <div class="admin-doctor-copy">
                            <h2>{{ $doctor->name }}</h2>
                            <p>{{ $specialty }}</p>
                        </div>
                        <div class="admin-doctor-actions" aria-label="Aksi untuk {{ $doctor->name }}">
                            <a class="admin-doctor-edit" href="{{ route('admin.doctors.edit', $doctor) }}" aria-label="Edit {{ $doctor->name }}">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m14 6 4 4M4 20l4.3-.9L19 8.4 15.6 5 5 15.6zM13.7 6.9l3.4 3.4"/></svg>
                                <span>Edit</span>
                            </a>
                            <button class="admin-doctor-delete" type="button" data-delete-url="{{ route('admin.doctors.destroy', $doctor) }}" data-doctor-name="{{ $doctor->name }}" aria-label="Hapus {{ $doctor->name }}">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M9 7V4h6v3m3 0-1 13H7L6 7m4 4v5m4-5v5"/></svg>
                                <span>Hapus</span>
                            </button>
                        </div>
                    </article>
                @empty
                    <p class="admin-doctors-empty">{{ request('q') ? 'Dokter tidak ditemukan.' : 'Belum ada data dokter.' }}</p>
                @endforelse
            </div>
        </main>

        @include('admin.partials.navigation', ['active' => 'doctors'])
    </div>

    <dialog class="admin-doctor-dialog" id="delete-doctor-dialog" aria-labelledby="delete-doctor-title">
        <form id="delete-doctor-form" method="post">
            @csrf
            @method('DELETE')
            <h2 id="delete-doctor-title">Hapus data dokter?</h2>
            <p class="admin-doctor-dialog-name" id="delete-doctor-name"></p>
            <p>Data dokter ini akan dihapus dari daftar aktif.</p>
            <div class="admin-doctor-dialog-actions">
                <button type="button" data-close-doctor-dialog>Kembali</button>
                <button class="is-danger" type="submit">Hapus</button>
            </div>
        </form>
    </dialog>

    <script>
        const deleteDialog = document.querySelector('#delete-doctor-dialog');
        const deleteForm = document.querySelector('#delete-doctor-form');
        const deleteName = document.querySelector('#delete-doctor-name');

        document.querySelectorAll('[data-delete-url]').forEach((button) => {
            button.addEventListener('click', () => {
                deleteForm.action = button.dataset.deleteUrl;
                deleteName.textContent = button.dataset.doctorName;
                deleteDialog.showModal();
            });
        });

        document.querySelector('[data-close-doctor-dialog]').addEventListener('click', () => deleteDialog.close());
    </script>
</body>
</html>
