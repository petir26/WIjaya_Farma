@php
    $items = [
        ['key' => 'store', 'label' => 'Toko', 'route' => 'admin.toko', 'icon' => 'store'],
        ['key' => 'orders', 'label' => 'Kelola Pesanan', 'route' => 'admin.orders', 'icon' => 'orders'],
        ['key' => 'doctors', 'label' => 'Kelola Dokter', 'route' => 'admin.doctors.index', 'icon' => 'doctors'],
        ['key' => 'chat', 'label' => 'Kelola Chat', 'route' => 'admin.chat', 'icon' => 'chat'],
        ['key' => 'profile', 'label' => 'Profil', 'route' => 'admin.profile', 'icon' => 'profile'],
    ];
@endphp

<nav class="beranda-bottom-nav admin-bottom-nav" aria-label="Navigasi admin">
    @foreach ($items as $item)
        <a class="nav-tab {{ $active === $item['key'] ? 'active' : '' }}" href="{{ route($item['route']) }}" @if ($active === $item['key']) aria-current="page" @endif>
            @if ($item['icon'] === 'store')
                <svg viewBox="0 0 36 36" aria-hidden="true"><path d="M4 6h3l3.2 16.4a3 3 0 0 0 3 2.4h15a3 3 0 0 0 2.9-2.3L34 12H9"/><circle cx="14" cy="30" r="2"/><circle cx="29" cy="30" r="2"/></svg>
            @elseif ($item['icon'] === 'orders')
                <svg viewBox="0 0 36 36" aria-hidden="true"><path d="M8 5h20v26H8zM13 12h10M13 18h10M13 24h6"/><path d="M5 9v22h19"/></svg>
            @elseif ($item['icon'] === 'doctors')
                <svg viewBox="0 0 36 36" aria-hidden="true"><circle cx="17" cy="10" r="5"/><path d="M7 28a10 10 0 0 1 20 0M25 8h8M29 4v8M24 27c1.5 0 3-1 3-3v-1"/><path d="M27 23a2 2 0 1 0-4 0v1a3 3 0 0 0 6 0"/></svg>
            @elseif ($item['icon'] === 'chat')
                <svg viewBox="0 0 36 36" aria-hidden="true"><path d="M5 7h26v19H16l-8 6v-6H5z"/><path d="M11 14h14M11 19h9"/></svg>
            @else
                <svg class="profile-icon" viewBox="0 0 36 36" aria-hidden="true"><circle cx="18" cy="11" r="6"/><path d="M5 32a13 13 0 0 1 26 0z"/></svg>
            @endif
            <span>{{ $item['label'] }}</span>
        </a>
    @endforeach
</nav>
