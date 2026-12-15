<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#10183f"><meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Detail Pesanan | Wijaya Farma</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="beranda-page admin-doctors-page admin-orders-page admin-order-detail-page">
    <div class="beranda-screen admin-doctors-screen admin-orders-screen">
        <header class="beranda-header admin-doctors-header admin-orders-header admin-order-detail-header">
            <div class="status-bar" aria-label="Waktu 9:41"><span>9:41</span><span class="status-icons" aria-hidden="true"><svg class="signal-icon" viewBox="0 0 24 16"><path d="M2 12h3v3H2zm5-4h3v7H7zm5-4h3v11h-3zm5-3h3v14h-3z" /></svg><svg class="wifi-icon" viewBox="0 0 20 16"><path d="M1 5a13 13 0 0 1 18 0M4.5 8.5a8 8 0 0 1 11 0M8 12a3 3 0 0 1 4 0" /><circle cx="10" cy="14" r=".8" /></svg><svg class="battery-icon" viewBox="0 0 28 16"><rect x="1" y="1.5" width="23" height="13" rx="3.5" /><path d="M26 5.5v5" /></svg></span></div>
            <a class="admin-order-back" href="{{ route('admin.orders') }}" aria-label="Kembali ke daftar pesanan">‹</a><h1>Detail Pesanan</h1>
        </header>
        <main class="admin-order-detail-content">
            @if (session('status'))<p class="admin-order-flash" role="status">{{ session('status') }}</p>@endif
            <section class="admin-order-detail-card admin-order-summary">
                <div class="admin-order-detail-top"><div><span class="admin-detail-caption">ID PESANAN</span><h2>#{{ $order->order_number }}</h2></div><span class="admin-order-badge is-{{ $order->status === 'selesai' ? 'success' : ($order->status === 'dikirim' ? 'info' : ($order->status === 'diproses' ? 'warning' : (in_array($order->status, ['dibatalkan'], true) ? 'muted' : 'pending'))) }}">{{ $statuses[$order->status] ?? ucfirst(str_replace('_', ' ', $order->status)) }}</span></div>
                <div class="admin-order-meta-grid"><div><span>Tanggal pesanan</span><strong>{{ $order->created_at->translatedFormat('d F Y, H:i') }}</strong></div><div><span>Metode pemenuhan</span><strong>{{ $order->fulfillment_method === 'pickup' ? 'Ambil di apotek' : 'Pengiriman' }}</strong></div><div><span>Pembayaran</span><strong>{{ $order->payment_method ?: 'Belum dipilih' }} · {{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}</strong></div></div>
            </section>
            <section class="admin-order-detail-card"><div class="admin-order-section-heading"><h2>Informasi Pelanggan</h2></div><div class="admin-order-customer admin-order-detail-customer"><span class="admin-order-avatar" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($order->user?->name ?? 'P', 0, 1)) }}</span><div><strong>{{ $order->user?->name ?? 'Pelanggan dihapus' }}</strong><span>{{ $order->user?->phone ?: 'Nomor telepon belum tersedia' }}</span>@if ($order->user?->email)<span>{{ $order->user->email }}</span>@endif</div></div><div class="admin-order-address"><span>{{ $order->fulfillment_method === 'pickup' ? 'Lokasi pengambilan' : 'Alamat pengiriman' }}</span><p>{{ $order->fulfillment_method === 'pickup' ? ($order->pharmacy_branch ?: 'Cabang belum ditentukan') : ($order->shipping_address ?: $order->shipment?->address ?: 'Alamat belum tersedia') }}</p></div></section>
            <section class="admin-order-detail-card"><div class="admin-order-section-heading"><h2>Rincian Produk</h2><span>{{ $order->items->sum('quantity') }} item</span></div><div class="admin-order-products">
                @foreach ($order->items as $item)<div class="admin-order-product"><div class="admin-order-product-icon" aria-hidden="true">＋</div><div class="admin-order-product-copy"><strong>{{ $item->product_name }}</strong><span>{{ $item->product_package ?: 'Produk' }} · {{ $item->quantity }} item</span></div><strong>Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}</strong></div>@endforeach
            </div><div class="admin-order-total"><span>Total Pesanan</span><strong>Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}</strong></div></section>
            @if ($order->shipment)<section class="admin-order-detail-card"><div class="admin-order-section-heading"><h2>Informasi Pengiriman</h2><span>{{ ucfirst(str_replace('_', ' ', $order->shipment->status)) }}</span></div><div class="admin-order-meta-grid"><div><span>Kurir</span><strong>{{ $order->shipment->courier ?: 'Belum ditentukan' }}</strong></div><div><span>Nomor resi</span><strong>{{ $order->shipment->tracking_number ?: 'Belum tersedia' }}</strong></div></div></section>@endif
            @if ($order->prescriptions->isNotEmpty())
                <section class="admin-order-detail-card admin-prescription-card">
                    <div class="admin-order-section-heading"><div><h2>Resep Dokter</h2><p>Periksa dokumen resep sebelum memproses pesanan obat resep.</p></div><span>{{ $order->prescriptions->count() }} file</span></div>
                    <div class="admin-prescription-list">
                        @foreach ($order->prescriptions as $prescription)
                            <article class="admin-prescription-row">
                                <div class="admin-prescription-file-icon" aria-hidden="true">{{ $prescription->mime_type === 'application/pdf' ? 'PDF' : 'IMG' }}</div>
                                <div class="admin-prescription-copy"><strong>{{ $prescription->original_name }}</strong><span>{{ $prescription->product?->name ?? 'Resep pelanggan' }}</span></div>
                                <span class="admin-prescription-status is-{{ $prescription->verification_status === 'terverifikasi' ? 'verified' : ($prescription->verification_status === 'ditolak' ? 'rejected' : 'pending') }}">{{ ucfirst(str_replace('_', ' ', $prescription->verification_status)) }}</span>
                                <a class="admin-prescription-view" href="{{ route('admin.orders.prescriptions.show', [$order, $prescription]) }}" target="_blank" rel="noopener">Lihat resep</a>
                                <div class="admin-prescription-review-actions">
                                    <form method="post" action="{{ route('admin.orders.prescriptions.status', [$order, $prescription]) }}">@csrf @method('PATCH')<input type="hidden" name="verification_status" value="terverifikasi"><button class="is-verified" type="submit">Tandai terverifikasi</button></form>
                                    <form method="post" action="{{ route('admin.orders.prescriptions.status', [$order, $prescription]) }}">@csrf @method('PATCH')<input type="hidden" name="verification_status" value="ditolak"><button class="is-rejected" type="submit">Perlu diperiksa</button></form>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif
            <button class="admin-order-update-button" type="button" data-open-status>Ubah Status Pesanan</button>
        </main>
        @include('admin.partials.navigation', ['active' => 'orders'])
    </div>
    <dialog class="admin-order-dialog" id="order-status-dialog" aria-labelledby="order-status-title">
        <form method="post" action="{{ route('admin.orders.status', $order) }}">
            @csrf @method('PATCH')
            <span class="admin-order-dialog-kicker">#{{ $order->order_number }}</span><h2 id="order-status-title">Ubah Status Pesanan</h2><p>Pilih status terbaru untuk pesanan ini.</p>
            <label for="order-status">Status pesanan</label><select id="order-status" name="status" required>@foreach ($statuses as $key => $label)<option value="{{ $key }}" @selected($order->status === $key)>{{ $label }}</option>@endforeach</select>
            @error('status')<p class="admin-order-error">{{ $message }}</p>@enderror
            <div class="admin-order-dialog-actions"><button type="button" data-close-status>Kembali</button><button class="primary" type="submit">Simpan Perubahan</button></div>
        </form>
    </dialog>
    <script>
        const statusDialog = document.querySelector('#order-status-dialog');
        document.querySelector('[data-open-status]').addEventListener('click', () => statusDialog.showModal());
        document.querySelector('[data-close-status]').addEventListener('click', () => statusDialog.close());
        @if ($errors->has('status')) statusDialog.showModal(); @endif
    </script>
</body>
</html>
