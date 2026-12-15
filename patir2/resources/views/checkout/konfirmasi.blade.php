<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#121f4d">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Checkout | Wijaya Farma</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="order-confirm-page">
    <main class="order-confirm-screen">
        <header class="order-confirm-header">
            <div class="confirm-status"><strong>9:41</strong><span aria-hidden="true"><i></i><i></i><i></i><i></i><b>◔</b><em></em></span></div>
            <a href="{{ route('checkout') }}" class="confirm-back" aria-label="Kembali ke keranjang">‹</a>
            <h1>Checkout</h1>
        </header>

        <div class="order-confirm-content">
            <section class="confirm-section address-section">
                <p class="confirm-eyebrow">Delivery Address</p>
                <h2>Alamat Pengiriman</h2>
                <div class="address-card">
                    <p id="shipping-address">Pilih alamat pengiriman</p>
                    <span class="location-icon" aria-hidden="true"><i></i></span>
                    <a href="{{ route('checkout.address') }}" class="edit-address">Ubah Alamat</a>
                </div>
            </section>

            <section class="confirm-section pharmacy-section">
                <p class="confirm-eyebrow">Selected Pharmacy</p>
                <h2>Apotek Terpilih</h2>
                <div class="pharmacy-card">
                    <strong id="selected-pharmacy">Wijaya Farma, Cabang<br>Banjarmasin Tengah</strong>
                    <span>● &nbsp;Jl. Gatot Subroto No. 45, Banjarmasin</span>
                    <b>★ 4,8 (2,533) dari anda</b>
                </div>
                <fieldset class="fulfillment-options">
                    <legend>Metode pemenuhan</legend>
                    <label><input type="radio" name="fulfillment_method" value="delivery" checked> Diantar ke alamat</label>
                    <label><input type="radio" name="fulfillment_method" value="pickup"> Ambil di apotek</label>
                </fieldset>
            </section>

            <section class="confirm-section summary-section">
                <p class="confirm-eyebrow">Item Summary</p>
                <h2>Ringkasan Item</h2>
                <div class="summary-grid" id="summary-grid"></div>
                <p class="summary-empty" id="summary-empty" hidden>Keranjang masih kosong. <a href="{{ route('toko') }}">Kembali ke Toko</a></p>
            </section>

            <section class="confirm-section prescription-section" id="prescription-section" hidden>
                <p class="confirm-eyebrow">Upload Prescription</p>
                <h2>Unggah Resep Dokter</h2>
                <p class="prescription-help" id="prescription-help">Lampirkan resep dokter agar apoteker dapat meninjau pesanan Anda.</p>
                <div class="prescription-upload-list" id="prescription-upload-list"></div>
            </section>

            <section class="confirm-section payment-section">
                <p class="confirm-eyebrow">Payment Method</p>
                <h2>Metode Pembayaran</h2>
                <div class="payment-card">
                    <div class="payment-options">
                        <span><i class="payment-badge ovo-badge">ovo</i>OVO</span>
                        <span><i class="payment-badge gopay-badge">G</i>GoPay</span>
                    </div>
                    <button type="button" id="choose-payment">Pilih Metode</button>
                </div>
            </section>

            <section class="confirm-total">
                <div><p class="confirm-eyebrow">Total Payment</p><span>Total Pembayaran</span></div>
                <strong id="order-total">Rp 0</strong>
            </section>

            <button class="place-order-button" type="button" id="place-order">Buat Pesanan</button>
        </div>
        <div class="home-indicator" aria-hidden="true"></div>
    </main>

    <dialog class="checkout-action-dialog" id="payment-dialog" aria-labelledby="payment-dialog-title">
        <div class="payment-dialog-handle" aria-hidden="true"></div>
        <div class="payment-dialog-heading">
            <div><span class="payment-dialog-eyebrow">PEMBAYARAN</span><h2 id="payment-dialog-title">Pilih Metode Pembayaran</h2><p>Pilih metode pembayaran yang ingin Anda gunakan.</p></div>
            <button type="button" class="payment-dialog-close" data-close-payment aria-label="Tutup pilihan pembayaran">×</button>
        </div>
        <div class="payment-choice-list" role="radiogroup" aria-label="Metode pembayaran">
            <button type="button" class="payment-choice" role="radio" aria-checked="false" data-payment="OVO"><i class="payment-badge ovo-badge">ovo</i><span class="payment-choice-copy"><strong>OVO</strong><small>Bayar dengan saldo OVO</small></span><span class="payment-choice-indicator" aria-hidden="true"></span></button>
            <button type="button" class="payment-choice" role="radio" aria-checked="false" data-payment="GoPay"><i class="payment-badge gopay-badge">G</i><span class="payment-choice-copy"><strong>GoPay</strong><small>Bayar dengan saldo GoPay</small></span><span class="payment-choice-indicator" aria-hidden="true"></span></button>
            <button type="button" class="payment-choice" role="radio" aria-checked="false" data-payment="QRIS"><img class="payment-qris-logo" src="{{ asset('images/qris-logo.png') }}" alt=""><span class="payment-choice-copy"><strong>QRIS</strong><small>Scan QR menggunakan aplikasi bank atau e-wallet</small></span><span class="payment-choice-indicator" aria-hidden="true"></span></button>
        </div>
        <button type="button" class="payment-dialog-confirm" id="confirm-payment-choice" disabled>Pilih Metode</button>
        <button type="button" class="payment-dialog-cancel" data-close-payment>Kembali</button>
    </dialog>
    <dialog class="qr-payment-dialog" id="qr-dialog" aria-labelledby="qr-dialog-title">
        <div class="qr-payment-card">
            <button type="button" class="qr-close-btn" id="close-qr-dialog" aria-label="Tutup pembayaran">&times;</button>
            <div class="qr-image-container">
                <img id="qr-payment-img" src="{{ asset('images/qris-pembayaran.png') }}" alt="QRIS Apotek WijayaFarma">
            </div>
            <button type="button" class="qr-download-btn" id="download-qr-btn">Unduh Gambar</button>
        </div>
    </dialog>
    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        let orderCart = [];
        let uploadedPrescriptions = [];
        let paymentMethod = '';
        let selectedAddressId = null;
        const formatRupiah = (amount) => `Rp ${new Intl.NumberFormat('id-ID').format(amount)}`;
        const escapeHtml = (value) => String(value).replace(/[&<>"']/g, (char) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' })[char]);
        const renderSummary = () => {
            const total = orderCart.reduce((sum, item) => sum + (Number(item.product.price) * Number(item.quantity)), 0);
            document.querySelector('#order-total').textContent = formatRupiah(total);
            document.querySelector('#summary-empty').hidden = orderCart.length > 0;
            document.querySelector('#summary-grid').innerHTML = orderCart.map((item) => `
                <article class="summary-item">
                    <img src="{{ asset('images') }}/${escapeHtml(item.product.image || '')}" alt="${escapeHtml(item.product.name)}">
                    <div><strong>${escapeHtml(item.product.name)}</strong><span>x${Number(item.quantity)}</span></div>
                    <b>${formatRupiah(Number(item.product.price) * Number(item.quantity))}</b>
                </article>`).join('');
        };
        const renderPrescriptionUploads = () => {
            const section = document.querySelector('#prescription-section');
            const list = document.querySelector('#prescription-upload-list');
            const requiredProducts = orderCart.filter((item) => item.product.requires_prescription);
            const uploadProducts = requiredProducts.length > 0 ? requiredProducts : orderCart.slice(0, 1);
            section.hidden = orderCart.length === 0;
            document.querySelector('#prescription-help').textContent = requiredProducts.length > 0
                ? 'Obat tertentu membutuhkan resep dokter. Unggah resep yang sesuai untuk melanjutkan pesanan.'
                : 'Lampirkan resep dokter secara opsional agar apoteker dapat meninjau pesanan Anda.';
            list.innerHTML = uploadProducts.map((item) => {
                const existing = uploadedPrescriptions.filter((prescription) => Number(prescription.product_id) === Number(item.product.id)).at(0);
                return `
                    <div class="prescription-upload-item">
                        <span class="prescription-product-name">${escapeHtml(item.product.name)}</span>
                        <label class="prescription-upload-card" for="prescription-file-${escapeHtml(item.product.id)}">
                            <span class="prescription-upload-copy"><strong data-prescription-file-name="${escapeHtml(item.product.id)}">${existing ? escapeHtml(existing.original_name) : 'Unggah file berformat .jpg, .png, dan .pdf'}</strong><small data-prescription-upload-status="${escapeHtml(item.product.id)}" role="status" aria-live="polite">${existing ? 'Resep terunggah · Siap ditinjau apoteker' : 'Maksimal ukuran file 5 MB'}</small></span>
                            <span class="prescription-paperclip" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m8.5 12.5 7.1-7.1a3.5 3.5 0 0 1 4.9 5l-9.4 9.4a5 5 0 0 1-7.1-7.1l9-9"/></svg></span>
                            <input id="prescription-file-${escapeHtml(item.product.id)}" class="prescription-file-input" type="file" accept=".jpg,.jpeg,.png,.pdf,application/pdf,image/jpeg,image/png" data-prescription-product="${escapeHtml(item.product.id)}" aria-label="Unggah resep untuk ${escapeHtml(item.product.name)}">
                        </label>
                    </div>`;
            }).join('');
        };
        const loadCheckout = async () => {
            const [cartResponse, profileResponse] = await Promise.all([
                fetch('{{ route('client.cart.index') }}', { headers: { 'Accept': 'application/json' } }),
                fetch('{{ route('client.profile.show') }}', { headers: { 'Accept': 'application/json' } }),
            ]);
            const cartData = await cartResponse.json();
            const profileData = await profileResponse.json();
            const addressResponse = await fetch('{{ route('client.addresses.index') }}', { headers: { 'Accept': 'application/json' } });
            const addressData = addressResponse.ok ? await addressResponse.json() : { addresses: [] };
            const prescriptionResponse = await fetch('{{ route('client.prescriptions.index') }}', { headers: { 'Accept': 'application/json' } });
            const prescriptionData = prescriptionResponse.ok ? await prescriptionResponse.json() : { prescriptions: [] };
            if (cartResponse.ok) orderCart = cartData.items;
            uploadedPrescriptions = prescriptionData.prescriptions || [];
            const selectedAddress = addressData.addresses.find((address) => address.is_default) || addressData.addresses[0];
            if (selectedAddress) {
                selectedAddressId = selectedAddress.id;
                document.querySelector('#shipping-address').textContent = `${selectedAddress.label}: ${selectedAddress.address}`;
            } else if (profileResponse.ok && profileData.client.address) {
                document.querySelector('#shipping-address').textContent = profileData.client.address;
            }
            renderSummary();
            renderPrescriptionUploads();
        };
        document.querySelector('#prescription-upload-list').addEventListener('change', async (event) => {
            const input = event.target.closest('[data-prescription-product]');
            const file = input?.files?.[0];
            if (!input || !file) return;

            const productId = input.dataset.prescriptionProduct;
            const status = document.querySelector(`[data-prescription-upload-status="${productId}"]`);
            const fileName = document.querySelector(`[data-prescription-file-name="${productId}"]`);
            const body = new FormData();
            body.append('product_id', productId);
            body.append('file', file);
            status.textContent = 'Mengunggah resep...';
            input.disabled = true;

            try {
                const response = await fetch('{{ route('client.prescriptions.store') }}', {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                    body,
                });
                const result = await response.json();
                if (!response.ok) throw new Error(result.message || Object.values(result.errors || {}).flat()[0] || 'Resep gagal diunggah.');

                uploadedPrescriptions = [result.prescription, ...uploadedPrescriptions.filter((prescription) => Number(prescription.product_id) !== Number(productId))];
                fileName.textContent = result.prescription.original_name;
                status.textContent = 'Resep terunggah · Siap ditinjau apoteker';
            } catch (error) {
                status.textContent = error.message || 'Resep gagal diunggah. Coba lagi.';
                input.value = '';
            } finally {
                input.disabled = false;
            }
        });
        const paymentDialog = document.querySelector('#payment-dialog');
        const qrDialog = document.querySelector('#qr-dialog');
        let pendingPaymentMethod = '';
        const openPaymentDialog = () => {
            pendingPaymentMethod = paymentMethod;
            document.querySelectorAll('[data-payment]').forEach((option) => {
                const selected = option.dataset.payment === pendingPaymentMethod;
                option.classList.toggle('is-selected', selected);
                option.setAttribute('aria-checked', String(selected));
            });
            document.querySelector('#confirm-payment-choice').disabled = !pendingPaymentMethod;
            paymentDialog.showModal();
        };
        document.querySelector('#choose-payment').addEventListener('click', openPaymentDialog);
        document.querySelectorAll('[data-close-payment]').forEach((button) => button.addEventListener('click', () => paymentDialog.close()));
        document.querySelectorAll('[data-payment]').forEach((button) => button.addEventListener('click', () => {
            pendingPaymentMethod = button.dataset.payment;
            document.querySelectorAll('[data-payment]').forEach((option) => {
                const selected = option === button;
                option.classList.toggle('is-selected', selected);
                option.setAttribute('aria-checked', String(selected));
            });
            document.querySelector('#confirm-payment-choice').disabled = false;
        }));
        document.querySelector('#confirm-payment-choice').addEventListener('click', () => {
            if (!pendingPaymentMethod) return;
            paymentMethod = pendingPaymentMethod;
            document.querySelector('#choose-payment').textContent = paymentMethod;
            paymentDialog.close();
        });
        document.querySelectorAll('[name="fulfillment_method"]').forEach((input) => input.addEventListener('change', () => {
            document.querySelector('.address-section').hidden = input.value === 'pickup';
            document.querySelector('.pharmacy-section').classList.toggle('is-pickup-selected', input.value === 'pickup');
        }));
        document.querySelector('#place-order').addEventListener('click', async () => {
            if (!orderCart.length) { window.location.href = '{{ route('toko') }}'; return; }
            const requiredProductIds = orderCart.filter((item) => item.product.requires_prescription).map((item) => Number(item.product.id));
            const missingPrescription = requiredProductIds.some((productId) => !uploadedPrescriptions.some((prescription) => Number(prescription.product_id) === productId));
            if (missingPrescription) {
                window.alert('Unggah resep dokter untuk setiap obat yang memerlukannya sebelum membuat pesanan.');
                document.querySelector('#prescription-section').scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }
            if (!paymentMethod) { paymentDialog.showModal(); return; }
            if (document.querySelector('[name="fulfillment_method"]:checked').value === 'delivery' && !selectedAddressId) {
                window.alert('Tambahkan alamat pengiriman terlebih dahulu.');
                window.location.href = '{{ route('checkout.address') }}';
                return;
            }
            const placeOrderButton = document.querySelector('#place-order');
            placeOrderButton.disabled = true;
            try {
                const response = await fetch('{{ route('client.orders.store') }}', {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                    body: JSON.stringify({
                        fulfillment_method: document.querySelector('[name="fulfillment_method"]:checked').value,
                        shipping_address: document.querySelector('#shipping-address').textContent.replace(/\s+/g, ' ').trim(),
                        saved_address_id: selectedAddressId,
                        pharmacy_branch: localStorage.getItem('wijaya-pharmacy-branch') || 'Banjarmasin Tengah',
                        payment_method: paymentMethod,
                        prescription_ids: [...new Set(uploadedPrescriptions.filter((prescription) => orderCart.some((item) => Number(item.product.id) === Number(prescription.product_id))).map((prescription) => prescription.id))],
                    }),
                });
                const result = await response.json();
                if (!response.ok) { window.alert(result.message || 'Pesanan belum berhasil dibuat.'); return; }
                orderCart = [];
                qrDialog.showModal();
            } catch (error) {
                window.alert('Gagal menghubungi server. Coba lagi.');
            } finally {
                placeOrderButton.disabled = false;
            }
        });
        document.querySelector('#close-qr-dialog').addEventListener('click', () => {
            qrDialog.close();
            window.location.href = '{{ route('riwayat') }}';
        });
        document.querySelector('#download-qr-btn').addEventListener('click', async () => {
            const qrImg = document.querySelector('#qr-payment-img');
            const imageUrl = qrImg.src;
            try {
                const res = await fetch(imageUrl);
                const blob = await res.blob();
                const blobUrl = URL.createObjectURL(blob);
                const link = document.createElement('a');
                link.href = blobUrl;
                link.download = 'QRIS-Pembayaran-WijayaFarma.png';
                document.body.appendChild(link);
                link.click();
                link.remove();
                URL.revokeObjectURL(blobUrl);
            } catch (e) {
                const link = document.createElement('a');
                link.href = imageUrl;
                link.download = 'QRIS-Pembayaran-WijayaFarma.png';
                link.target = '_blank';
                document.body.appendChild(link);
                link.click();
                link.remove();
            }
        });
        const selectedBranch = localStorage.getItem('wijaya-pharmacy-branch');
        if (selectedBranch) document.querySelector('#selected-pharmacy').innerHTML = `Wijaya Farma, Cabang<br>${escapeHtml(selectedBranch)}`;
        loadCheckout().catch(() => { document.querySelector('#summary-empty').hidden = false; });
    </script>
</body>
</html>
