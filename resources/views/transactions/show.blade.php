@extends('layout')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="d-flex justify-content-between mb-3">
                <a href="{{ route('history') }}" class="btn btn-light"><i class="bi bi-arrow-left"></i> Kembali</a>
                <button onclick="window.print()" class="btn btn-dark"><i class="bi bi-printer"></i> Cetak Struk</button>
            </div>

            <div class="card border-0 shadow-sm p-4 position-relative">
                <div
                    style="position: absolute; bottom: -10px; left: 0; width: 100%; height: 10px; background: radial-gradient(circle, transparent 70%, #fff 75%) 50% 0/20px 20px repeat-x; transform: rotate(180deg);">
                </div>

                <div class="text-center mb-4 border-bottom border-dashed pb-4">
                    <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                        style="width: 50px; height: 50px;">
                        <i class="bi bi-cup-hot-fill fs-4"></i>
                    </div>
                    <h4 class="fw-bold m-0">KOPIQ CAFE</h4>
                    <p class="text-muted small mb-0">Jl. Teknologi No. 34, Jakarta</p>
                    <p class="text-muted small">021-555-0123</p>
                </div>

                <div class="d-flex justify-content-between mb-2 small">
                    <span class="text-muted">No. Order</span>
                    <span class="fw-bold">#{{ $transaction->id }}</span>
                </div>
                <div class="d-flex justify-content-between mb-4 small">
                    <span class="text-muted">Tanggal</span>
                    <span class="fw-bold">{{ $transaction->created_at->format('d/m/Y H:i') }}</span>
                </div>

                <div class="mb-4">
                    @foreach($transaction->products as $product)
                        <div class="d-flex justify-content-between mb-2">
                            <div>
                                <span class="fw-bold d-block text-dark">{{ $product->name }}</span>
                                <small class="text-muted">{{ $product->pivot->quantity }} x
                                    {{ number_format($product->pivot->price_at_transaction, 0, ',', '.') }}</small>
                            </div>
                            <span class="fw-bold">Rp
                                {{ number_format($product->pivot->quantity * $product->pivot->price_at_transaction, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="border-top border-dashed pt-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="fw-bold fs-5">Total</span>
                        <span class="fw-bold fs-5">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between small text-muted">
                        <span>Kasir</span>
                        <span>{{ $transaction->user->name }}</span>
                    </div>
                </div>

                <div class="text-center mt-5 pt-3">
                    <p class="fw-bold mb-0">Terima Kasih!</p>
                    <small class="text-muted">Silahkan datang kembali</small>
                </div>
            </div>
        </div>
    </div>
@endsection