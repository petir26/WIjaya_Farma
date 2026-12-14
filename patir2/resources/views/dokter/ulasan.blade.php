<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#121b4e">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $mode === 'list' ? 'Ulasan '.$doctor->name : 'Ulasan Dokter' }} | Wijaya Farma</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="beranda-page doctor-review-page">
    @php
        $doctorImages = [
            'Dr. Jon D Ojan' => 'dr-jon.png',
            'Ir. Dr. Syarif' => 'dr-syarif.png',
            'Dr. Fatir D H' => 'dr-fatir.png',
        ];
        $doctorPhoto = $doctor->doctor_photo_path
            ? asset($doctor->doctor_photo_path)
            : (isset($doctorImages[$doctor->name]) ? asset('images/konsultasi/'.$doctorImages[$doctor->name]) : null);
        $doctorInitials = collect(explode(' ', trim($doctor->name)))
            ->filter()
            ->take(2)
            ->map(fn ($part) => mb_substr($part, 0, 1))
            ->join('');
        $isSuccess = $mode === 'success';
    @endphp
    <div class="beranda-screen doctor-review-screen" style="--consultation-pattern: url('{{ asset('images/konsultasi/background.png') }}')">
        <header class="doctor-review-header">
            <div class="status-bar" aria-label="Waktu 9:41">
                <span>9:41</span>
                <span class="status-icons" aria-hidden="true">
                    <svg class="signal-icon" viewBox="0 0 24 16"><path d="M2 12h3v3H2zm5-4h3v7H7zm5-4h3v11h-3zm5-3h3v14h-3z" /></svg>
                    <svg class="wifi-icon" viewBox="0 0 20 16"><path d="M1 5a13 13 0 0 1 18 0M4.5 8.5a8 8 0 0 1 11 0M8 12a3 3 0 0 1 4 0" /><circle cx="10" cy="14" r=".8" /></svg>
                    <svg class="battery-icon" viewBox="0 0 28 16"><rect x="1" y="1.5" width="23" height="13" rx="3.5" /><path d="M26 5.5v5" /></svg>
                </span>
            </div>
            <div class="doctor-review-titlebar">
                <a href="{{ $mode === 'list' ? route('konsultasi') : route('riwayat') }}" aria-label="Kembali">
                    <svg viewBox="0 0 32 32" aria-hidden="true"><path d="M19 5 8 16l11 11M9 16h20" /></svg>
                </a>
                <h1>{{ $mode === 'list' ? 'Ulasan Dokter' : 'Ulasan Dokter' }}</h1>
                <span aria-hidden="true"></span>
            </div>
        </header>

        <main class="doctor-review-content">
            @if ($mode === 'list')
                <section class="doctor-review-summary" aria-label="Ringkasan ulasan dokter">
                    @if ($doctorPhoto)<img src="{{ $doctorPhoto }}" alt="Foto {{ $doctor->name }}">@else<div class="doctor-review-avatar-placeholder" aria-hidden="true">{{ $doctorInitials }}</div>@endif
                    <div>
                        <h2>{{ $doctor->name }}</h2>
                        <p>{{ $doctor->doctor_specialty ?: 'Dokter Umum' }}</p>
                        <strong><span aria-hidden="true">★</span> {{ $reviewCount ? number_format((float) $averageRating, 1) : '—' }} <small>({{ $reviewCount }} ulasan)</small></strong>
                    </div>
                </section>
                <h2 class="doctor-review-section-title">Ulasan Pasien</h2>
                <div class="doctor-review-list">
                    @forelse ($reviews as $item)
                        <article class="doctor-review-item">
                            <div class="doctor-review-item-heading">
                                <strong>{{ $item->user->name }}</strong>
                                <time datetime="{{ $item->created_at->toDateString() }}">{{ $item->created_at->translatedFormat('d F Y') }}</time>
                            </div>
                            <div class="doctor-review-stars" aria-label="{{ $item->rating }} dari 5 bintang">@for ($star = 1; $star <= 5; $star++)<span class="{{ $star <= $item->rating ? 'is-filled' : '' }}">★</span>@endfor</div>
                            <p>{{ $item->comment }}</p>
                        </article>
                    @empty
                        <div class="doctor-review-empty">
                            <span aria-hidden="true">☆</span>
                            <h3>Belum ada ulasan</h3>
                            <p>Ulasan pasien untuk {{ $doctor->name }} akan tampil di sini.</p>
                        </div>
                    @endforelse
                </div>
                @if ($reviews->hasPages())
                    <div class="doctor-review-pagination">{{ $reviews->links() }}</div>
                @endif
            @elseif ($isSuccess)
                <section class="doctor-review-success" aria-live="polite">
                    <div class="doctor-review-success-icon" aria-hidden="true"><svg viewBox="0 0 32 32"><path d="m7 16 6 6L25 10" /></svg></div>
                    <h2>Ulasan berhasil dikirim</h2>
                    <p>Terima kasih telah membagikan pengalaman konsultasi Anda.</p>
                    <div class="doctor-review-stars doctor-review-stars--large" aria-label="Rating {{ $review->rating }} dari 5 bintang">@for ($star = 1; $star <= 5; $star++)<span class="{{ $star <= $review->rating ? 'is-filled' : '' }}">★</span>@endfor</div>
                    <blockquote>{{ $review->comment }}</blockquote>
                    <a class="doctor-review-primary" href="{{ route('riwayat') }}">Kembali ke riwayat</a>
                </section>
            @else
                <section class="doctor-review-form-wrap">
                    <div class="doctor-review-summary">
                        @if ($doctorPhoto)<img src="{{ $doctorPhoto }}" alt="Foto {{ $doctor->name }}">@else<div class="doctor-review-avatar-placeholder" aria-hidden="true">{{ $doctorInitials }}</div>@endif
                        <div>
                            <h2>{{ $consultation->doctor_name }}</h2>
                            <p>{{ $doctor->doctor_specialty ?: 'Dokter Umum' }}</p>
                            <span>Konsultasi selesai</span>
                        </div>
                    </div>
                    <form class="doctor-review-form" id="doctor-review-form" method="POST" action="{{ route('client.consultations.reviews.store', $consultation) }}" novalidate>
                        @csrf
                        <fieldset class="doctor-review-rating-field">
                            <legend>Bagaimana pengalaman konsultasi Anda?</legend>
                            <div class="doctor-review-rating-inputs" role="radiogroup" aria-label="Pilih rating">
                                @for ($star = 5; $star >= 1; $star--)
                                    <input id="review-star-{{ $star }}" name="rating" type="radio" value="{{ $star }}" @checked((string) old('rating', '') === (string) $star)>
                                    <label for="review-star-{{ $star }}" aria-label="{{ $star }} dari 5 bintang">★</label>
                                @endfor
                            </div>
                            @error('rating')<p class="doctor-review-error" id="rating-error">{{ $message }}</p>@enderror
                            <p class="doctor-review-error" id="rating-client-error" hidden>Pilih rating bintang untuk dokter.</p>
                        </fieldset>
                        <div class="doctor-review-comment-field">
                            <label for="review-comment">Tulis Ulasan Dokter</label>
                            <textarea id="review-comment" name="comment" rows="5" maxlength="3000" placeholder="Ceritakan pengalaman Anda saat berkonsultasi...">{{ old('comment') }}</textarea>
                            @error('comment')<p class="doctor-review-error">{{ $message }}</p>@enderror
                            <p class="doctor-review-error" id="comment-client-error" hidden>Tulis ulasan sebelum mengirim.</p>
                            <span class="doctor-review-counter"><span id="review-character-count">{{ mb_strlen(old('comment', '')) }}</span>/3000</span>
                        </div>
                        <button class="doctor-review-primary" type="submit">Kirim Ulasan</button>
                    </form>
                </section>
                <dialog class="doctor-review-confirm" id="doctor-review-confirm" aria-labelledby="doctor-review-confirm-title">
                    <span class="doctor-review-confirm-star" aria-hidden="true">★</span>
                    <h2 id="doctor-review-confirm-title">Kirim ulasan ini?</h2>
                    <p>Ulasan Anda akan membantu pasien lain mengenal dokter ini.</p>
                    <div class="doctor-review-confirm-actions">
                        <button type="button" data-cancel-review>Batal</button>
                        <button type="button" data-confirm-review>Kirim</button>
                    </div>
                </dialog>
            @endif
        </main>

        <nav class="beranda-bottom-nav" aria-label="Navigasi utama">
            <a class="nav-tab" href="{{ route('beranda') }}"><svg viewBox="0 0 32 32" aria-hidden="true"><path d="m3 14 13-11 13 11v14H19v-9h-6v9H3z" /></svg><span>Beranda</span></a>
            <a class="nav-tab" href="{{ route('toko') }}"><svg viewBox="0 0 40 40" aria-hidden="true"><path d="M3 5h4l3.5 18.5a4 4 0 0 0 4 3.2h17a4 4 0 0 0 3.9-3l3.1-12.3H9" /><circle cx="15" cy="33" r="2.8" /><circle cx="31" cy="33" r="2.8" /></svg><span>Toko</span></a>
            <a class="nav-tab" href="{{ route('konsultasi') }}"><svg viewBox="0 0 36 36" aria-hidden="true"><path d="M5 5h26v21H15l-9 7z" /></svg><span>Konsultasi</span></a>
            <a class="nav-tab active" href="{{ route('riwayat') }}" aria-current="page"><svg viewBox="0 0 36 36" aria-hidden="true"><path d="M3 6c6-2 11-1 15 2 4-3 9-4 15-2v24c-6-2-11-1-15-2-4-3-9-4-15-2zM18 8v24" /></svg><span>Riwayat</span></a>
            <a class="nav-tab" href="{{ route('profil') }}"><svg class="profile-icon" viewBox="0 0 36 36" aria-hidden="true"><circle cx="18" cy="11" r="6" /><path d="M5 32a13 13 0 0 1 26 0z" /></svg><span>Profil</span></a>
        </nav>
    </div>
    @if ($mode === 'form')
        <script>
            const reviewForm = document.querySelector('#doctor-review-form');
            const reviewDialog = document.querySelector('#doctor-review-confirm');
            const reviewComment = document.querySelector('#review-comment');
            const characterCount = document.querySelector('#review-character-count');
            reviewComment.addEventListener('input', () => characterCount.textContent = reviewComment.value.length);
            reviewForm.addEventListener('submit', (event) => {
                const rating = reviewForm.querySelector('input[name="rating"]:checked');
                const comment = reviewComment.value.trim();
                document.querySelector('#rating-client-error').hidden = Boolean(rating);
                document.querySelector('#comment-client-error').hidden = Boolean(comment);
                reviewComment.classList.toggle('has-error', !comment);
                if (!rating || !comment) {
                    event.preventDefault();
                    return;
                }
                if (!reviewForm.dataset.confirmed) {
                    event.preventDefault();
                    reviewDialog.showModal();
                }
            });
            document.querySelector('[data-cancel-review]').addEventListener('click', () => reviewDialog.close());
            document.querySelector('[data-confirm-review]').addEventListener('click', () => {
                reviewForm.dataset.confirmed = 'true';
                reviewDialog.close();
                reviewForm.requestSubmit();
            });
        </script>
    @endif
</body>
</html>
