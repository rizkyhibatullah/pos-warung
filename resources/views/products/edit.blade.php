@extends('layouts.app')

@section('content')
<div class="container col-md-6">
    <h3 class="fw-semibold text-primary mb-4">✏️ Edit Produk</h3>

    <div class="card p-4 shadow-sm">
        <form method="POST" action="{{ route('products.update', $product->id) }}">
            @csrf @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Produk</label>
                <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="category_id" class="form-select">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $c)
                    <option value="{{ $c->id }}" {{ $product->category_id == $c->id ? 'selected' : '' }}>
                        {{ $c->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga</label>
                <input type="number" name="price" class="form-control" value="{{ $product->price }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stock" class="form-control" value="{{ $product->stock }}" required>
            </div>

            <button class="btn btn-primary w-100 mt-3">Update Produk</button>
        </form>
    </div>
</div>
@endsection