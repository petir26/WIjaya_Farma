<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#10183f"><meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kelola Pesanan | Wijaya Farma</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="beranda-page admin-doctors-page admin-orders-page">
    <div class="beranda-screen admin-doctors-screen admin-orders-screen">
        <header class="beranda-header admin-doctors-header admin-orders-header">
            <div class="status-bar" aria-label="Waktu 9:41"><span>9:41</span><span class="status-icons" aria-hidden="true"><svg class="signal-icon" viewBox="0 0 24 16"><path d="M2 12h3v3H2zm5-4h3v7H7zm5-4h3v11h-3zm5-3h3v14h-3z" /></svg><svg class="wifi-icon" viewBox="0 0 20 16"><path d="M1 5a13 13 0 0 1 18 0M4.5 8.5a8 8 0 0 1 11 0M8 12a3 3 0 0 1 4 0" /><circle cx="10" cy="14" r=".8" /></svg><svg class="battery-icon" viewBox="0 0 28 16"><rect x="1" y="1.5" width="23" height="13" rx="3.5" /><path d="M26 5.5v5" /></svg></span></div>
            <h1>Kelola Pesanan</h1>
        </header>
        <main class="admin-orders-content">
            <div class="admin-orders-heading"><div><p class="admin-orders-eyebrow">TOKO WIJAYA FARMA</p><h2>Daftar Pesanan</h2><p class="admin-orders-subtitle">Pantau dan kelola pesanan pelanggan</p></div><span class="admin-orders-total">{{ $orders->total() }} pesanan</span></div>
            <form class="admin-order-search" action="{{ route('admin.orders') }}" method="get" role="search">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="7.2"/><path d="m16.2 16.2 5 5"/></svg>
                <label class="visually-hidden" for="order-search">Cari ID pesanan atau nama pelanggan</label>
                <input id="order-search" name="q" type="search" placeholder="Cari ID pesanan atau nama pelanggan" value="{{ request('q') }}" autocomplete="off">
                @if ($activeStatus !== 'semua')<input type="hidden" name="status" value="{{ $activeStatus }}">@endif
                <button type="submit">Cari</button>
            </form>
            <nav class="admin-order-filters" aria-label="Filter status pesanan">
                @foreach (['semua' => 'Semua', 'menunggu_pembayaran' => 'Menunggu', 'diproses' => 'Diproses', 'dikirim' => 'Dikirim'] as $key => $label)
                    <a href="{{ route('admin.orders', array_filter(['status' => $key === 'semua' ? null : $key, 'q' => request('q')])) }}" class="{{ $activeStatus === $key ? 'active' : '' }}" @if ($activeStatus === $key) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </nav>
            @if (session('status'))<p class="admin-order-flash" role="status">{{ session('status') }}</p>@endif
            <div class="admin-order-list">
                @forelse ($orders as $order)
                    @php
                        $statusLabel = $statuses[$order->status] ?? ucfirst(str_replace('_', ' ', $order->status));
                        $statusClass = in_array($order->status, ['selesai'], true) ? 'success' : (in_array($order->status, ['dibatalkan'], true) ? 'muted' : (in_array($order->status, ['dikirim'], true) ? 'info' : (in_array($order->status, ['diproses'], true) ? 'warning' : 'pending')));
                    @endphp
                    <article class="admin-order-card">
                        <div class="admin-order-card-top"><div><span class="admin-order-id">#{{ $order->order_number }}</span><time datetime="{{ $order->created_at->toIso8601String() }}">{{ $order->created_at->translatedFormat('d M Y, H:i') }}</time></div><span class="admin-order-badge is-{{ $statusClass }}">{{ $statusLabel }}</span></div>
                        <div class="admin-order-customer"><span class="admin-order-avatar" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($order->user?->name ?? 'P', 0, 1)) }}</span><div><strong>{{ $order->user?->name ?? 'Pelanggan dihapus' }}</strong><span>{{ $order->items->count() }} produk · {{ ucfirst($order->fulfillment_method) }}</span></div></div>
                        <div class="admin-order-card-bottom"><div><span>Total pesanan</span><strong>Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}</strong></div><a href="{{ route('admin.orders.show', $order) }}">Lihat detail <span aria-hidden="true">→</span></a></div>
                    </article>
                @empty
                    <div class="admin-orders-empty"><span aria-hidden="true">⌕</span><h3>Pesanan belum ditemukan</h3><p>Coba ubah kata pencarian atau pilih status lain.</p></div>
                @endforelse
            </div>
            @if ($orders->hasPages())<div class="admin-orders-pagination">{{ $orders->links() }}</div>@endif
        </main>
        @include('admin.partials.navigation', ['active' => 'orders'])
    </div>
</body>
</html>
