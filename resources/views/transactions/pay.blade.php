@extends('layouts.app')

@section('content')
<h4>Pelunasan Utang - {{ $transaction->invoice }}</h4>

<form action="{{ route('transactions.pay.store', $transaction->id) }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Sisa Pembayaran:</label>
        <input type="text" class="form-control"
            value="Rp {{ number_format($transaction->remaining_amount, 0, ',', '.') }}" disabled>
    </div>

    <div class="mb-3">
        <label>Jumlah Dibayar:</label>
        <input type="number" name="amount" class="form-control" required min="1" step="100">
    </div>

    <button class="btn btn-success">Simpan Pelunasan</button>
</form>
@endsection