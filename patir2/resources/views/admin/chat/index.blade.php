<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#10183f"><meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kelola Chat | Wijaya Farma</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="beranda-page admin-doctors-page admin-chat-page">
    <div class="beranda-screen admin-doctors-screen admin-chat-screen">
        <header class="beranda-header admin-doctors-header admin-chat-header">
            <div class="status-bar" aria-label="Waktu 9:41"><span>9:41</span><span class="status-icons" aria-hidden="true"><svg class="signal-icon" viewBox="0 0 24 16"><path d="M2 12h3v3H2zm5-4h3v7H7zm5-4h3v11h-3zm5-3h3v14h-3z" /></svg><svg class="wifi-icon" viewBox="0 0 20 16"><path d="M1 5a13 13 0 0 1 18 0M4.5 8.5a8 8 0 0 1 11 0M8 12a3 3 0 0 1 4 0" /><circle cx="10" cy="14" r=".8" /></svg><svg class="battery-icon" viewBox="0 0 28 16"><rect x="1" y="1.5" width="23" height="13" rx="3.5" /><path d="M26 5.5v5" /></svg></span></div>
            <h1>Customer Service</h1>
        </header>
        <main class="admin-chat-content">
            <div class="admin-chat-heading"><div><p class="admin-chat-eyebrow">PUSAT BANTUAN</p><h2>Daftar Percakapan</h2><p>Kelola pertanyaan dan pesan pelanggan</p></div><span>{{ $messages->total() }} chat</span></div>
            <form class="admin-chat-search" action="{{ route('admin.chat') }}" method="get" role="search">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="7.2"/><path d="m16.2 16.2 5 5"/></svg><label class="visually-hidden" for="chat-search">Cari nama pelanggan atau pesan</label><input id="chat-search" name="q" type="search" value="{{ request('q') }}" placeholder="Cari nama pelanggan atau pesan" autocomplete="off"><button type="submit">Cari</button>
            </form>
            <nav class="admin-chat-filters" aria-label="Filter percakapan">
                @foreach (['semua' => 'Semua', 'menunggu' => 'Menunggu balasan', 'dibalas' => 'Sudah dibalas'] as $key => $label)
                    <a class="{{ request('status', 'semua') === $key ? 'active' : '' }}" href="{{ route('admin.chat', array_filter(['status' => $key === 'semua' ? null : $key, 'q' => request('q')])) }}">{{ $label }}</a>
                @endforeach
            </nav>
            <div class="admin-chat-thread-list">
                @forelse ($messages as $message)
                    @php($customerName = $message->user?->name ?? 'Pelanggan dihapus')
                    <a class="admin-chat-thread" href="{{ route('admin.chat.show', $message->user_id) }}">
                        <span class="admin-chat-avatar" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($customerName, 0, 1)) }}</span>
                        <span class="admin-chat-thread-main"><span class="admin-chat-thread-top"><strong>{{ $customerName }}</strong><time datetime="{{ $message->created_at->toIso8601String() }}">{{ $message->created_at->translatedFormat('d M, H:i') }}</time></span><span class="admin-chat-preview">{{ $message->admin_reply ? 'Admin: '.$message->admin_reply : $message->message }}</span><span class="admin-chat-thread-status {{ $message->status === 'dibalas' ? 'is-replied' : '' }}"><i aria-hidden="true"></i>{{ $message->status === 'dibalas' ? 'Sudah dibalas' : 'Menunggu balasan' }}</span></span>
                        <span class="admin-chat-chevron" aria-hidden="true">›</span>
                    </a>
                @empty
                    <div class="admin-chat-empty"><span aria-hidden="true">◌</span><h3>Belum ada percakapan</h3><p>Pesan dari pelanggan akan muncul di sini.</p></div>
                @endforelse
            </div>
            @if ($messages->hasPages())<div class="admin-chat-pagination">{{ $messages->links() }}</div>@endif
        </main>
        @include('admin.partials.navigation', ['active' => 'chat'])
    </div>
</body>
</html>
