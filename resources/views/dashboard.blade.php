@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-5">
    <div>
        <h2 class="fw-bold text-dark">Dashboard Overview</h2>
        <p class="text-muted">Pantau performa kafe Anda hari ini.</p>
    </div>
    <div class="d-flex gap-2">
        <span class="badge bg-white text-dark border px-3 py-2 rounded-pill">{{ now()->format('d M Y') }}</span>
    </div>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="card p-4 h-100">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="stat-card-icon bg-success-subtle text-success">
                    <i class="bi bi-cash-stack"></i>
                </div>
                <h6 class="text-muted mb-0">Total Pendapatan</h6>
            </div>
            <h3 class="fw-bold mb-0">Rp {{ number_format($totalSales, 0, ',', '.') }}</h3>
            <small class="text-success fw-bold">+ Rp {{ number_format($todaySales, 0, ',', '.') }} hari ini</small>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-4 h-100">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="stat-card-icon bg-primary-subtle text-primary">
                    <i class="bi bi-receipt-cutoff"></i>
                </div>
                <h6 class="text-muted mb-0">Total Transaksi</h6>
            </div>
            <h3 class="fw-bold mb-0">{{ $totalTransactions }}</h3>
            <small class="text-muted">Transaksi berhasil</small>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-4 h-100">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="stat-card-icon bg-warning-subtle text-warning">
                    <i class="bi bi-star-fill"></i>
                </div>
                <h6 class="text-muted mb-0">Produk Terlaris</h6>
            </div>
            <h4 class="fw-bold mb-0 text-truncate">{{ $productName }}</h4>
            <small class="text-muted">{{ $productSold }} item terjual</small>
        </div>
    </div>
</div>

<div class="card p-4">
    <h5 class="fw-bold mb-4">Grafik Penjualan (7 Hari Terakhir)</h5>
    <canvas id="salesChart" height="100"></canvas>
</div>

<script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    const salesChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartData->pluck('date')) !!},
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: {!! json_encode($chartData->pluck('total')) !!},
                borderColor: '#99582a',
                backgroundColor: 'rgba(153, 88, 42, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, grid: { borderDash: [5, 5] } }, x: { grid: { display: false } } }
        }
    });
</script>
@endsection