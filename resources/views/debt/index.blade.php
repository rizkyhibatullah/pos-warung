@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="fw-semibold text-primary mb-4">💸 Daftar Pelanggan Berutang</h3>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @elseif(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            @if($transactions->count() > 0)
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-secondary">
                    <tr>
                        <th>#</th>
                        <th>Nama Pelanggan</th>
                        <th>Invoice</th>
                        <th>Total</th>
                        <th>Sudah Dibayar</th>
                        <th>Sisa Utang</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transactions as $trx)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $trx->customer_name ?? '-' }}</td>
                        <td>{{ $trx->invoice }}</td>
                        <td>Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($trx->paid, 0, ',', '.') }}</td>
                        <td class="text-danger fw-bold">Rp {{ number_format($trx->remaining_amount, 0, ',', '.') }}</td>
                        <td>{{ $trx->created_at->format('d M Y H:i') }}</td>
                        <td>
                            <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#payModal"
                                data-id="{{ $trx->id }}" data-name="{{ $trx->customer_name }}"
                                data-remaining="{{ $trx->remaining_amount }}">
                                💰 Lunasi
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <div class="text-center text-muted p-4">
                Tidak ada pelanggan yang berutang 🎉
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Pelunasan -->
<div class="modal fade" id="payModal" tabindex="-1" aria-labelledby="payModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" id="payForm">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Pelunasan Utang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p><strong>Pelanggan:</strong> <span id="modal-customer"></span></p>
                    <p><strong>Sisa Utang:</strong> <span id="modal-remaining"></span></p>

                    <div class="mb-3">
                        <label for="amount" class="form-label">Jumlah Pelunasan</label>
                        <input type="number" name="amount" id="amount" class="form-control" required min="1">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
const payModal = document.getElementById('payModal');
payModal.addEventListener('show.bs.modal', event => {
    const button = event.relatedTarget;
    const id = button.getAttribute('data-id');
    const name = button.getAttribute('data-name');
    const remaining = parseInt(button.getAttribute('data-remaining'));

    document.getElementById('modal-customer').innerText = name;
    document.getElementById('modal-remaining').innerText = 'Rp ' + remaining.toLocaleString();

    document.getElementById('payForm').setAttribute('action', `/utang/${id}/pay`);
});
</script>
@endsection