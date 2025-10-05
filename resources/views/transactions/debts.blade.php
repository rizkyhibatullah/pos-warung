@extends('layouts.app')

@section('content')
<h4>Daftar Pelanggan Berutang</h4>

<table class="table table-bordered mt-3">
    <thead>
        <tr>
            <th>Nama Pelanggan</th>
            <th>Invoice</th>
            <th>Total</th>
            <th>Sisa Pembayaran</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($debts as $debt)
        <tr>
            <td>{{ $debt->customer_name ?? '-' }}</td>
            <td>{{ $debt->invoice }}</td>
            <td>Rp {{ number_format($debt->total, 0, ',', '.') }}</td>
            <td>Rp {{ number_format($debt->remaining_amount, 0, ',', '.') }}</td>
            <td><span class="badge bg-danger">Belum Lunas</span></td>
            <td>
                <a href="{{ route('transactions.pay', $debt->id) }}" class="btn btn-sm btn-success">
                    Pelunasan
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection