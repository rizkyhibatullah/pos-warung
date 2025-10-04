<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Struk - {{ $transaction->invoice }}</title>
    <style>
    /* Desain struk sederhana, sesuaikan lebar sesuai printer (mis: 80mm) */
    body {
        font-family: Arial, sans-serif;
        font-size: 12px;
        margin: 0;
        padding: 8px;
        color: #000;
    }

    .container {
        width: 160px;
    }

    /* 280px ~ 80mm */
    .center {
        text-align: center;
    }

    .bold {
        font-weight: 700;
    }

    .small {
        font-size: 11px;
        color: #444;
    }

    .items {
        width: 100%;
        margin-top: 8px;
    }

    .items th,
    .items td {
        text-align: left;
        padding: 4px 0;
    }

    .items td.qty {
        text-align: center;
        width: 40px;
    }

    .line {
        border-top: 1px dashed #000;
        margin: 8px 0;
    }

    .total {
        font-size: 14px;
        font-weight: 700;
    }
    </style>
</head>

<body>
    <div class="container">
        <div class="center">
            <div class="bold">NAMA WARUNG</div>
            <div class="small">Alamat / Telepon (opsional)</div>
            <div style="margin-top:6px;">========================</div>
        </div>

        <div style="margin-top:8px;">
            <div>Invoice: <span class="bold">{{ $transaction->invoice }}</span></div>
            <div>Tanggal : {{ $transaction->created_at->format('d M Y H:i') }}</div>
            <div class="small">Kasir : {{ $transaction->user_id ?? '-' }}</div>
        </div>

        <table class="items">
            <thead>
                <tr>
                    <th>Item</th>
                    <th class="qty">QTY</th>
                    <th class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaction->items as $it)
                <tr>
                    <td>{{ \Illuminate\Support\Str::limit($it->product->name ?? 'Produk hilang', 20) }}</td>
                    <td class="qty">{{ $it->quantity }}</td>
                    <td class="text-right">Rp {{ number_format($it->subtotal,0,',','.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="line"></div>

        <div style="display:flex; justify-content:space-between;">
            <div class="small">Total</div>
            <div class="total">Rp {{ number_format($transaction->total,0,',','.') }}</div>
        </div>

        <div style="margin-top:8px;">
            <div class="small">Terima kasih — Selamat berbelanja!</div>
            <div class="center small" style="margin-top:8px;">-- STRUK INI ADALAH BUKTI PEMBELIAN --</div>
        </div>

        <script>
        // otomatis membuka dialog print saat halaman dibuka (opsional)
        window.onload = function() {
            setTimeout(() => {
                window.print();
            }, 300);
        };
        </script>
    </div>
</body>

</html>