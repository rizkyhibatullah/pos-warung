document.getElementById('checkout-btn').addEventListener('click', async () => {
    try {
        if (cart.length === 0) return alert('Keranjang kosong!');

        const body = {
            items: cart.map(i => ({ product_id: i.id, quantity: i.quantity })),
            paid: parseFloat(document.getElementById('paid') ? document.getElementById('paid').value : 0) || 0
        };

        const res = await fetch('{{ route("pos.checkout") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(body)
        });

        // coba parse JSON (bisa gagal kalau server return non-json)
        const data = await res.json().catch(() => null);

        // debugging: lihat di console (bisa bantu cek masalah undefined)
        console.log('checkout response status:', res.status, data);

        if (res.ok && data && data.success) {
            alert('Transaksi berhasil! Invoice: ' + data.invoice);
            // reset cart, update UI
            cart = [];
            renderCart();
        } else {
            // coba ambil pesan dari fields yang mungkin ada
            const message = (data && (data.message || data.error)) || `HTTP ${res.status} - ${res.statusText}`;
            alert('Terjadi kesalahan: ' + message);
        }
    } catch (err) {
        console.error('checkout exception', err);
        alert('Terjadi kesalahan: ' + (err.message || 'unknown error'));
    }
});
