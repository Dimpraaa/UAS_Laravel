@extends('layout')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark">Riwayat Transaksi</h3>
            <p class="text-muted">Daftar transaksi yang
                {{ Auth::user()->role == 'admin' ? 'terjadi di sistem' : 'telah Anda lakukan' }}.
            </p>
        </div>
    </div>

    <div class="card border-0 shadow-sm overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="py-3 ps-4">ID</th>
                        <th class="py-3">Tanggal</th>
                        @if(auth()->user()->role == 'admin')
                        <th class="py-3">Kasir</th> @endif
                        <th class="py-3">Total</th>
                        <th class="py-3 text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $trx)
                        <tr>
                            <td class="ps-4 fw-bold">#{{ $trx->id }}</td>
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="fw-bold">{{ $trx->created_at->format('d M Y') }}</span>
                                    <small class="text-muted">{{ $trx->created_at->format('H:i') }} WIB</small>
                                </div>
                            </td>
                            @if(auth()->user()->role == 'admin')
                                <td>
                                    <span class="badge bg-white text-dark border px-2 py-1">
                                        <i class="bi bi-person-circle me-1"></i> {{ $trx->user->name ?? 'Deleted' }}
                                    </span>
                                </td>
                            @endif
                            <td class="fw-bold text-success">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</td>
                            <td class="text-end pe-4">
                                <a href="{{ route('transaction.show', $trx->id) }}"
                                    class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">Belum ada riwayat transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($transactions->hasPages())
            <div class="p-3 border-top">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>
@endsection