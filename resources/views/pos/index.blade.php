@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="fw-semibold text-primary mb-4">🧾 Kasir POS</h3>

    <!-- TOAST CONTAINER -->
    <div class="position-fixed top-0 end-0 p-3" style="z-index: 1055">
        <div id="toast-container"></div>
    </div>

    <div class="row">
        <!-- Katalog Produk -->
        <div class="col-md-8">
            <div class="card p-3 mb-3">
                <h5 class="fw-semibold mb-3">Cari Produk</h5>
                <input type="text" id="search" class="form-control mb-3" placeholder="Ketik nama produk...">
                <div class="row" id="product-list">
                    @foreach($products as $product)
                    <div class="col-md-4 mb-3 product-item" data-name="{{ strtolower($product->name) }}">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body text-center">
                                <h6 class="fw-bold">{{ $product->name }}</h6>
                                <p class="text-muted small">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                <button class="btn btn-sm btn-primary add-btn" data-id="{{ $product->id }}"
                                    data-name="{{ $product->name }}" data-price="{{ $product->price }}">
                                    Tambah
                                </button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Keranjang -->
        <div class="col-md-4">
            <div class="card p-3 shadow-sm">
                <h5 class="fw-semibold mb-3">🛒 Keranjang</h5>
                <table class="table table-sm align-middle" id="cart-table">
                    <thead class="table-secondary">
                        <tr>
                            <th>Produk</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
                <hr>
                <div class="d-flex justify-content-between">
                    <strong>Total:</strong>
                    <strong id="total">Rp 0</strong>
                </div>
                <button class="btn btn-success w-100 mt-3" id="checkout-btn">Selesaikan Transaksi</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Checkout -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmModalLabel">Konfirmasi Transaksi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Periksa kembali data transaksi sebelum disimpan:</p>
                <div class="d-flex justify-content-between mb-2">
                    <strong>Total:</strong>
                    <strong id="modal-total">Rp 0</strong>
                </div>

                <div class="mb-2">
                    <label for="customer_name" class="form-label">Nama Pelanggan (jika utang)</label>
                    <input type="text" id="customer_name" class="form-control" placeholder="Masukkan nama pelanggan...">
                </div>

                <div class="mb-2">
                    <label for="paid_amount" class="form-label">Jumlah Dibayar</label>
                    <input type="number" id="paid_amount" class="form-control"
                        placeholder="Masukkan nominal pembayaran">
                </div>

                <div class="mb-2">
                    <label for="payment_status" class="form-label">Status Pembayaran</label>
                    <select id="payment_status" class="form-select">
                        <option value="lunas">Lunas</option>
                        <option value="belum_lunas">Belum Lunas (Utang)</option>
                    </select>
                </div>

                <div class="alert alert-warning p-2 mt-2" id="remaining_alert" style="display:none;">
                    <strong>Sisa Utang:</strong> <span id="remaining_amount">Rp 0</span>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-success" id="confirm-checkout">Simpan Transaksi</button>
            </div>
        </div>
    </div>
</div>

<script>
let cart = [];

// Tambah produk ke keranjang
document.querySelectorAll('.add-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        const id = btn.dataset.id;
        const name = btn.dataset.name;
        const price = parseInt(btn.dataset.price);
        const existing = cart.find(i => i.id == id);
        if (existing) {
            existing.quantity++;
            existing.subtotal = existing.quantity * price;
        } else {
            cart.push({
                id,
                name,
                price,
                quantity: 1,
                subtotal: price
            });
        }
        renderCart();
    });
});

// Render keranjang
function renderCart() {
    const tbody = document.querySelector('#cart-table tbody');
    tbody.innerHTML = '';
    let total = 0;

    cart.forEach((item, index) => {
        total += item.subtotal;
        tbody.innerHTML += `
            <tr>
                <td>${item.name}</td>
                <td>
                    <input type="number" min="1" value="${item.quantity}" class="form-control form-control-sm qty-input" data-index="${index}">
                </td>
                <td>Rp ${item.subtotal.toLocaleString()}</td>
                <td><button class="btn btn-sm btn-danger remove-btn" data-index="${index}">x</button></td>
            </tr>`;
    });

    document.getElementById('total').innerText = 'Rp ' + total.toLocaleString();

    document.querySelectorAll('.remove-btn').forEach(btn => {
        btn.onclick = () => {
            cart.splice(btn.dataset.index, 1);
            renderCart();
        };
    });

    document.querySelectorAll('.qty-input').forEach(input => {
        input.onchange = e => {
            const index = e.target.dataset.index;
            cart[index].quantity = parseInt(e.target.value);
            cart[index].subtotal = cart[index].price * cart[index].quantity;
            renderCart();
        };
    });
}

// 🔔 Toast Bootstrap
function showToast(message, type = 'success') {
    const colors = {
        success: 'bg-success text-white',
        danger: 'bg-danger text-white',
        warning: 'bg-warning text-dark',
        info: 'bg-info text-dark'
    };

    const toastId = 'toast-' + Date.now();
    const container = document.getElementById('toast-container');
    container.insertAdjacentHTML('beforeend', `
        <div id="${toastId}" class="toast align-items-center ${colors[type] || colors.success} border-0 mb-2" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">${message}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>`);

    const toastEl = document.getElementById(toastId);
    const toast = new bootstrap.Toast(toastEl, {
        delay: 3000
    });
    toast.show();
    toastEl.addEventListener('hidden.bs.toast', () => toastEl.remove());
}

// Checkout → buka modal
document.getElementById('checkout-btn').addEventListener('click', () => {
    if (cart.length === 0) return showToast('Keranjang masih kosong!', 'warning');
    const total = cart.reduce((sum, i) => sum + i.subtotal, 0);
    document.getElementById('modal-total').innerText = 'Rp ' + total.toLocaleString();
    new bootstrap.Modal(document.getElementById('confirmModal')).show();
});

// Update sisa utang secara otomatis
document.getElementById('paid_amount').addEventListener('input', updateRemaining);
document.getElementById('payment_status').addEventListener('change', updateRemaining);

function updateRemaining() {
    const total = cart.reduce((sum, i) => sum + i.subtotal, 0);
    const paid = parseFloat(document.getElementById('paid_amount').value || 0);
    const remaining = total - paid;

    if (document.getElementById('payment_status').value === 'belum_lunas') {
        document.getElementById('remaining_alert').style.display = 'block';
        document.getElementById('remaining_amount').innerText = 'Rp ' + remaining.toLocaleString();
    } else {
        document.getElementById('remaining_alert').style.display = 'none';
    }
}

// Konfirmasi Checkout
document.getElementById('confirm-checkout').addEventListener('click', async () => {
    const modal = bootstrap.Modal.getInstance(document.getElementById('confirmModal'));
    const total = cart.reduce((sum, i) => sum + i.subtotal, 0);
    const paid = parseFloat(document.getElementById('paid_amount').value || 0);
    const payment_status = document.getElementById('payment_status').value;
    const customer_name = document.getElementById('customer_name').value || null;

    const response = await fetch('{{ route("pos.checkout") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            items: cart.map(i => ({
                product_id: i.id,
                quantity: i.quantity
            })),
            paid: paid,
            payment_status: payment_status,
            customer_name: customer_name
        })
    });

    const result = await response.json();
    modal.hide();

    if (result.success) {
        window.open('/transactions/' + result.transaction_id + '/receipt', '_blank');
        showToast('✅ Transaksi berhasil disimpan!', 'success');
        cart = [];
        renderCart();
    } else {
        showToast('❌ Gagal menyimpan transaksi: ' + result.message, 'danger');
    }
});

// Pencarian produk
document.getElementById('search').addEventListener('keyup', function() {
    const query = this.value.toLowerCase();
    document.querySelectorAll('.product-item').forEach(item => {
        item.style.display = item.dataset.name.includes(query) ? '' : 'none';
    });
});
</script>
@endsection