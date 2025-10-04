@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-4 fw-semibold text-primary">Dashboard Penjualan</h3>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card text-center bg-light">
                <div class="card-body">
                    <h6 class="text-muted">Penjualan Hari Ini</h6>
                    <h2 class="fw-bold text-success mt-2">Rp {{ number_format($salesToday, 0, ',', '.') }}</h2>
                    <p class="text-secondary small mb-0">Total omzet hari ini</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center bg-light">
                <div class="card-body">
                    <h6 class="text-muted">Jumlah Produk</h6>
                    <h2 class="fw-bold text-primary mt-2">{{ \App\Models\Product::count() }}</h2>
                    <p class="text-secondary small mb-0">Produk terdaftar di sistem</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center bg-light">
                <div class="card-body">
                    <h6 class="text-muted">Transaksi Bulan Ini</h6>
                    <h2 class="fw-bold text-warning mt-2">
                        {{ \App\Models\Transaction::whereMonth('created_at', now()->month)->count() }}</h2>
                    <p class="text-secondary small mb-0">Jumlah transaksi aktif</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card p-3">
        <h5 class="fw-semibold mb-3">📉 Stok Menipis</h5>
        @if($lowStock->count())
        <table class="table table-hover align-middle">
            <thead class="table-secondary">
                <tr>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                </tr>
            </thead>
            <tbody>
                @foreach($lowStock as $item)
                <tr>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->category->name ?? '-' }}</td>
                    <td>
                        <span class="badge bg-danger">{{ $item->stock }}</span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="alert alert-success mb-0">
            Semua stok aman 🎉
        </div>
        @endif
    </div>
</div>
@endsection