<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#10183f"><meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Percakapan Customer Service | Wijaya Farma</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="beranda-page admin-doctors-page admin-chat-page admin-chat-conversation-page">
    <div class="beranda-screen admin-doctors-screen admin-chat-screen admin-chat-conversation-screen">
        <header class="beranda-header admin-doctors-header admin-chat-header admin-chat-conversation-header">
            <div class="status-bar" aria-label="Waktu 9:41"><span>9:41</span><span class="status-icons" aria-hidden="true"><svg class="signal-icon" viewBox="0 0 24 16"><path d="M2 12h3v3H2zm5-4h3v7H7zm5-4h3v11h-3zm5-3h3v14h-3z" /></svg><svg class="wifi-icon" viewBox="0 0 20 16"><path d="M1 5a13 13 0 0 1 18 0M4.5 8.5a8 8 0 0 1 11 0M8 12a3 3 0 0 1 4 0" /><circle cx="10" cy="14" r=".8" /></svg><svg class="battery-icon" viewBox="0 0 28 16"><rect x="1" y="1.5" width="23" height="13" rx="3.5" /><path d="M26 5.5v5" /></svg></span></div>
            <a class="admin-chat-back" href="{{ route('admin.chat') }}" aria-label="Kembali ke daftar chat">‹</a>
            <span class="admin-chat-avatar admin-chat-header-avatar" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->name, 0, 1)) }}</span>
            <div class="admin-chat-profile"><h1>{{ $user->name }}</h1><p><i aria-hidden="true"></i> Pelanggan</p></div>
        </header>
        <main class="admin-chat-conversation-content" id="chat-conversation">
            @if (session('status'))<p class="admin-chat-flash" role="status">{{ session('status') }}</p>@endif
            @forelse ($messages as $message)
                <div class="admin-chat-day-separator"><span>{{ $message->created_at->translatedFormat('d F Y') }}</span></div>
                <article class="admin-chat-message-group" id="message-{{ $message->id }}">
                    <div class="admin-chat-bubble admin-chat-bubble-customer"><p>{{ $message->message }}</p><time datetime="{{ $message->created_at->toIso8601String() }}">{{ $message->created_at->format('H:i') }}</time></div>
                    @if ($message->attachment_path)
                        <a class="admin-chat-attachment" href="{{ route('admin.chat.attachment', $message) }}" target="_blank" rel="noopener">Lihat lampiran</a>
                    @endif
                    @if ($message->admin_reply)
                        <div class="admin-chat-bubble admin-chat-bubble-admin"><span class="admin-chat-admin-label">Balasan Admin</span><p>{{ $message->admin_reply }}</p><time datetime="{{ $message->updated_at->toIso8601String() }}">{{ $message->updated_at->format('H:i') }}</time></div>
                    @endif
                </article>
            @empty
                <div class="admin-chat-empty"><h3>Belum ada pesan</h3><p>Percakapan ini belum memiliki pesan.</p></div>
            @endforelse
        </main>
        <div class="admin-chat-compose-area">
            @if ($messages->isNotEmpty() && ! $messages->last()->admin_reply)
                <form class="admin-chat-composer" action="{{ route('admin.chat.reply', $user) }}" method="post">
                    @csrf<input type="hidden" name="message_id" value="{{ $messages->last()->id }}">
                    <button class="admin-chat-quick-trigger" type="button" data-open-quick-replies aria-label="Pilih balasan cepat"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m13 2-8 12h6l-1 8 9-13h-6z"/></svg></button>
                    <label class="visually-hidden" for="chat-reply">Tulis balasan</label><textarea id="chat-reply" name="reply" rows="1" required maxlength="5000" placeholder="Ketik balasan...">{{ old('reply') }}</textarea>
                    <button class="admin-chat-send" type="submit" aria-label="Kirim balasan"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 11 18-8-8 18-2.5-7.5zM10.5 13.5 21 3"/></svg></button>
                </form>
                @error('reply')<p class="admin-chat-validation">{{ $message }}</p>@enderror
            @else
                <p class="admin-chat-waiting">Balasan sudah dikirim. Menunggu pesan selanjutnya dari pelanggan.</p>
            @endif
        </div>
        @include('admin.partials.navigation', ['active' => 'chat'])
    </div>

    @if ($messages->isNotEmpty() && ! $messages->last()->admin_reply)
        <dialog class="admin-chat-quick-dialog" id="quick-replies-dialog" aria-labelledby="quick-replies-title">
            <div class="admin-chat-dialog-heading"><div><span>WIJAYA FARMA</span><h2 id="quick-replies-title">Balasan Cepat</h2><p>Pilih pesan untuk ditambahkan ke kolom balasan.</p></div><button type="button" data-close-quick-replies aria-label="Tutup">×</button></div>
            <div class="admin-chat-quick-list">
                <button type="button" data-quick-reply="Halo, terima kasih sudah menghubungi Wijaya Farma. Ada yang bisa kami bantu?">Salam pembuka<span>Halo, terima kasih sudah menghubungi kami…</span></button>
                <button type="button" data-quick-reply="Pesanan Anda sedang kami proses. Kami akan mengabari Anda jika ada pembaruan.">Pesanan sedang diproses<span>Kami akan mengabari Anda jika ada pembaruan.</span></button>
                <button type="button" data-quick-reply="Pesanan Anda sedang dalam perjalanan. Silakan pantau status pengiriman melalui menu Riwayat.">Pesanan dalam pengiriman<span>Pantau status melalui menu Riwayat.</span></button>
                <button type="button" data-quick-reply="Terima kasih atas informasinya. Tim kami akan membantu menindaklanjuti kendala Anda.">Kami tindak lanjuti<span>Tim kami akan membantu kendala Anda.</span></button>
            </div>
            <button class="admin-chat-quick-cancel" type="button" data-close-quick-replies>Kembali</button>
        </dialog>
        <script>
            const quickDialog = document.querySelector('#quick-replies-dialog');
            const replyInput = document.querySelector('#chat-reply');
            replyInput.addEventListener('keydown', (event) => {
                if (event.key === 'Enter' && !event.shiftKey && !event.isComposing) {
                    event.preventDefault();
                    replyInput.form.requestSubmit();
                }
            });
            document.querySelector('[data-open-quick-replies]').addEventListener('click', () => quickDialog.showModal());
            document.querySelectorAll('[data-close-quick-replies]').forEach((button) => button.addEventListener('click', () => quickDialog.close()));
            document.querySelectorAll('[data-quick-reply]').forEach((button) => button.addEventListener('click', () => {
                replyInput.value = button.dataset.quickReply;
                quickDialog.close();
                replyInput.focus();
            }));
            @if ($errors->has('reply')) quickDialog.close(); @endif
            const conversation = document.querySelector('#chat-conversation');
            conversation.scrollTop = conversation.scrollHeight;
        </script>
    @endif
</body>
</html>
