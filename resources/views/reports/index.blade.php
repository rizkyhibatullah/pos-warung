@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-semibold text-primary">📊 Laporan Penjualan</h3>
        <form method="GET" class="d-flex">
            <select name="filter" class="form-select form-select-sm me-2" onchange="this.form.submit()">
                <option value="daily" {{ $filter == 'daily' ? 'selected' : '' }}>Harian</option>
                <option value="monthly" {{ $filter == 'monthly' ? 'selected' : '' }}>Bulanan</option>
            </select>
        </form>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-start border-primary border-4">
                <div class="card-body">
                    <h6 class="text-muted mb-1">Penjualan Hari Ini</h6>
                    <h4 class="fw-bold">Rp {{ number_format($todaySales, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-start border-success border-4">
                <div class="card-body">
                    <h6 class="text-muted mb-1">Penjualan Bulan Ini</h6>
                    <h4 class="fw-bold">Rp {{ number_format($monthSales, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-start border-warning border-4">
                <div class="card-body">
                    <h6 class="text-muted mb-1">Total Transaksi</h6>
                    <h4 class="fw-bold">{{ $totalTransactions }}</h4>
                </div>
            </div>
        </div>
    </div>

    {{-- Charts --}}
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="card p-3 shadow-sm">
                <h5 class="mb-3">Grafik Penjualan 30 Hari Terakhir</h5>
                <canvas id="dailyChart" height="160"></canvas>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3 shadow-sm">
                <h5 class="mb-3">Grafik Penjualan 12 Bulan</h5>
                <canvas id="monthlyChart" height="160"></canvas>
            </div>
        </div>
    </div>

    {{-- Detail laporan tabel (existing) --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="fw-semibold mb-3">Detail Laporan ({{ $filter == 'daily' ? 'Harian' : 'Bulanan' }})</h5>
            @if($reports->count())
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Periode</th>
                        <th>Total Penjualan</th>
                        <th>Jumlah Transaksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reports as $r)
                    <tr>
                        <td>{{ $r->period }}</td>
                        <td>Rp {{ number_format($r->total_sales, 0, ',', '.') }}</td>
                        <td>{{ $r->transaction_count }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <p class="text-muted text-center">Belum ada data transaksi.</p>
            @endif
        </div>
    </div>
</div>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const dailyLabels = @json($dailyLabels);
    const dailyData = @json($dailyData);
    const monthlyLabels = @json($monthlyLabels);
    const monthlyData = @json($monthlyData);

    const ctxDaily = document.getElementById('dailyChart');
    const ctxMonthly = document.getElementById('monthlyChart');

    if (ctxDaily) {
        new Chart(ctxDaily, {
            type: 'line',
            data: {
                labels: dailyLabels,
                datasets: [{
                    label: 'Omzet Harian (Rp)',
                    data: dailyData,
                    borderColor: '#0d6efd',
                    backgroundColor: 'rgba(13,110,253,0.2)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 3
                }]
            },
            options: {
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: ctx => 'Rp ' + ctx.parsed.y.toLocaleString()
                        }
                    }
                },
                scales: {
                    y: {
                        ticks: {
                            callback: value => 'Rp ' + value.toLocaleString()
                        }
                    }
                }
            }
        });
    }

    if (ctxMonthly) {
        new Chart(ctxMonthly, {
            type: 'bar',
            data: {
                labels: monthlyLabels,
                datasets: [{
                    label: 'Omzet Bulanan (Rp)',
                    data: monthlyData,
                    backgroundColor: '#198754',
                    borderRadius: 8
                }]
            },
            options: {
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: ctx => 'Rp ' + ctx.parsed.y.toLocaleString()
                        }
                    }
                },
                scales: {
                    y: {
                        ticks: {
                            callback: value => 'Rp ' + value.toLocaleString()
                        }
                    }
                }
            }
        });
    }
});
</script>

@endsection