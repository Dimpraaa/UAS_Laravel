@extends('layout')

@section('content')
<div class="card p-4 border-0 shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Laporan Penjualan</h3>
            <p class="text-muted mb-0">Rekap transaksi harian kafe.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
            &larr; Kembali ke Dashboard
        </a>
    </div>
    
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th class="py-3">No</th>
                    <th class="py-3">Tanggal & Waktu</th>
                    <th class="py-3">Kasir Bertugas</th>
                    <th class="py-3">Total Transaksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $trx)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $trx->created_at->format('d M Y, H:i') }} WIB</td>
                    <td>
                        <span class="badge bg-light text-dark border">
                            {{ $trx->user->name ?? 'User Terhapus' }}
                        </span>
                    </td>
                    <td class="fw-bold text-success">
                        Rp {{ number_format($trx->total_amount, 0, ',', '.') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-5 text-muted">Belum ada data transaksi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection