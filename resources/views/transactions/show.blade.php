@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Detail Transaksi #{{ $transaction->invoice }}</h4>
    <p><strong>Tanggal:</strong> {{ $transaction->created_at->format('d M Y H:i') }}</p>
    <p><strong>Total:</strong> Rp {{ number_format($transaction->total, 0, ',', '.') }}</p>

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Qty</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaction->items as $item)
            <tr>
                <td>{{ $item->product->name }}</td>
                <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                <td>{{ $item->quantity }}</td>
                <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('transactions.index') }}" class="btn btn-secondary mt-3">Kembali</a>
</div>
@endsection