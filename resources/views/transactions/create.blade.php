@extends('layout')

@section('content')
<style>
    .category-tab { cursor: pointer; transition: all 0.3s; border: 1px solid #eee; background: white; }
    .category-tab:hover, .category-tab.active { background-color: #432818; color: white; border-color: #432818; transform: translateY(-2px); }
    .product-card { transition: all 0.2s; cursor: pointer; overflow: hidden; }
    .product-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.08) !important; }
    .product-img { height: 140px; object-fit: cover; width: 100%; background-color: #f0f0f0; }
    .receipt-box { background: #fff; border: 1px solid #eee; position: relative; }
    .receipt-box::after {
        content: ""; position: absolute; bottom: -10px; left: 0; width: 100%; height: 10px;
        background: radial-gradient(circle, transparent 70%, #fff 75%) 50% 0/20px 20px repeat-x;
        transform: rotate(180deg);
    }
    .scroll-hide::-webkit-scrollbar { display: none; }
</style>

<div class="row h-100 g-4">
    <div class="col-lg-8 d-flex flex-column h-100">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold text-dark m-0">Menu Order</h4>
                <p class="text-muted small m-0">Pilih kategori menu di bawah</p>
            </div>
            <div class="position-relative w-25">
                <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                <input type="text" id="searchMenu" class="form-control rounded-pill ps-5 border-0 shadow-sm" placeholder="Cari menu..." style="background: #fff;">
            </div>
        </div>

        <div class="d-flex gap-3 mb-4 overflow-auto pb-2 scroll-hide">
            <div class="category-tab px-4 py-2 rounded-pill shadow-sm active" onclick="filterMenu('all', this)">Semua</div>
            <div class="category-tab px-4 py-2 rounded-pill shadow-sm" onclick="filterMenu('kopi', this)">☕ Kopi</div>
            <div class="category-tab px-4 py-2 rounded-pill shadow-sm" onclick="filterMenu('non-kopi', this)">🥤 Non-Kopi</div>
            <div class="category-tab px-4 py-2 rounded-pill shadow-sm" onclick="filterMenu('makanan', this)">🥐 Makanan</div>
        </div>
        
        <div class="row g-3 overflow-auto scroll-hide" style="max-height: 75vh; padding-bottom: 50px;">
            @foreach($products as $product)
            @php
                // Logika Sederhana untuk Gambar & Kategori Dummy
                $lowerName = strtolower($product->name);
                $imgKeyword = 'food';
                $category = 'makanan';
                
                if(str_contains($lowerName, 'kopi') || str_contains($lowerName, 'americano') || str_contains($lowerName, 'latte')) {
                    $imgKeyword = 'coffee';
                    $category = 'kopi';
                } elseif(str_contains($lowerName, 'tea') || str_contains($lowerName, 'ice') || str_contains($lowerName, 'jus')) {
                    $imgKeyword = 'drink';
                    $category = 'non-kopi';
                }
                
                $imgUrl = "https://source.unsplash.com/400x300/?" . $imgKeyword . "&sig=" . $product->id;
                // Alternatif jika Unsplash lambat, pakai placeholder warna
                $bgColor = $category == 'kopi' ? '#6f4e37' : ($category == 'makanan' ? '#d4a373' : '#a8dadc');
            @endphp

            <div class="col-md-4 col-sm-6 menu-item" data-category="{{ $category }}" data-name="{{ $lowerName }}">
                <div class="card h-100 border-0 shadow-sm product-card rounded-4" 
                     onclick="addToCart({{ $product->id }}, '{{ $product->name }}', {{ $product->price }}, {{ $product->stock }})">
                    
                    <div class="product-img d-flex align-items-center justify-content-center text-white fw-bold fs-1" 
                         style="background: linear-gradient(135deg, {{ $bgColor }}, #333);">
                        {{ substr($product->name, 0, 1) }}
                    </div>

                    <div class="card-body p-3">
                        <h6 class="fw-bold text-dark mb-1 text-truncate">{{ $product->name }}</h6>
                        <div class="d-flex justify-content-between align-items-end">
                            <span class="text-primary fw-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            @if($product->stock > 0)
                                <small class="text-muted bg-light px-2 py-1 rounded">{{ $product->stock }} left</small>
                            @else
                                <span class="badge bg-danger">Habis</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="receipt-box rounded-4 shadow-sm h-100 d-flex flex-column p-4">
            <div class="text-center mb-4 pb-3 border-bottom border-dashed">
                <h5 class="fw-bold text-uppercase m-0" style="letter-spacing: 2px;">Order Bill</h5>
                <small class="text-muted">{{ now()->format('d M Y, H:i') }}</small>
            </div>
            
            <div class="flex-grow-1 overflow-auto scroll-hide mb-3" id="cart-area">
                <div id="empty-state" class="text-center py-5 opacity-50">
                    <i class="bi bi-basket3 display-1"></i>
                    <p class="mt-2">Keranjang kosong</p>
                </div>
                <div id="cart-items"></div>
            </div>

            <div class="border-top border-dashed pt-3 mt-auto">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Subtotal</span>
                    <span class="fw-bold" id="cart-total">Rp 0</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Pajak (0%)</span>
                    <span class="fw-bold">Rp 0</span>
                </div>
                <div class="d-flex justify-content-between mb-4">
                    <span class="fw-bold fs-5 text-dark">Total</span>
                    <span class="fw-bold fs-5 text-primary" id="cart-grand-total">Rp 0</span>
                </div>
                
                <button type="button" onclick="showPaymentModal()" class="btn btn-dark w-100 py-3 rounded-3 fw-bold shadow-lg" style="background: #432818;">
                    Bayar Sekarang <i class="bi bi-arrow-right ms-2"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="paymentModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Pembayaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form action="{{ route('transaction.store') }}" method="POST">
                    @csrf
                    <div id="hidden-cart-inputs"></div>
                    
                    <div class="bg-light p-3 rounded-3 text-center mb-4">
                        <small class="text-muted text-uppercase fw-bold">Total yang harus dibayar</small>
                        <h1 class="fw-bold text-dark m-0 mt-1" id="modal-total-display">Rp 0</h1>
                    </div>

                    <div class="mb-4">
                        <label class="fw-bold mb-2">Uang Tunai</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-white border-end-0">Rp</span>
                            <input type="number" id="cash-input" class="form-control border-start-0" placeholder="0">
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="text-muted fw-bold">Kembalian</span>
                        <span class="fw-bold fs-4 text-success" id="change-display">Rp 0</span>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-3 rounded-3 fw-bold" id="btn-process" disabled style="background: #432818; border:none;">
                        Selesaikan Transaksi
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
let cart = {};
let grandTotal = 0;

// Filter Script
function filterMenu(category, element) {
    document.querySelectorAll('.category-tab').forEach(el => el.classList.remove('active'));
    element.classList.add('active');

    let items = document.querySelectorAll('.menu-item');
    items.forEach(item => {
        if(category === 'all' || item.getAttribute('data-category') === category) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

// Search Script
document.getElementById('searchMenu').addEventListener('keyup', function() {
    let value = this.value.toLowerCase();
    document.querySelectorAll('.menu-item').forEach(item => {
        item.style.display = item.getAttribute('data-name').includes(value) ? 'block' : 'none';
    });
});

// Cart Logic
function addToCart(id, name, price, stock) {
    if(stock <= 0) return Swal.fire({ icon: 'error', title: 'Oops...', text: 'Stok produk habis!' });

    if(!cart[id]) {
        cart[id] = { name: name, price: price, qty: 1, max: stock };
    } else {
        if(cart[id].qty >= stock) return Swal.fire({ icon: 'warning', title: 'Maksimal Stok', text: 'Stok tidak mencukupi!' });
        cart[id].qty++;
    }
    renderCart();
}

function updateQty(id, change) {
    if(cart[id]) {
        cart[id].qty += change;
        if(cart[id].qty <= 0) delete cart[id];
        else if(cart[id].qty > cart[id].max) cart[id].qty = cart[id].max;
    }
    renderCart();
}

function renderCart() {
    let html = '';
    let inputs = '';
    grandTotal = 0;
    let count = 0;

    for(let id in cart) {
        let item = cart[id];
        let subtotal = item.price * item.qty;
        grandTotal += subtotal;
        count++;

        html += `
        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom border-dashed">
            <div style="width: 60%;">
                <h6 class="mb-1 fw-bold text-dark text-truncate">${item.name}</h6>
                <small class="text-muted">Rp ${item.price.toLocaleString('id-ID')}</small>
            </div>
            <div class="d-flex align-items-center bg-light rounded-pill px-2">
                <button type="button" onclick="updateQty(${id}, -1)" class="btn btn-sm text-danger fw-bold px-2">-</button>
                <span class="fw-bold small mx-1">${item.qty}</span>
                <button type="button" onclick="updateQty(${id}, 1)" class="btn btn-sm text-success fw-bold px-2">+</button>
            </div>
            <div class="fw-bold text-end" style="width: 20%;">
                ${(subtotal/1000).toFixed(0)}k
            </div>
        </div>`;

        inputs += `<input type="hidden" name="cart[${id}][quantity]" value="${item.qty}">`;
    }

    document.getElementById('cart-items').innerHTML = html;
    document.getElementById('hidden-cart-inputs').innerHTML = inputs;
    
    let formattedTotal = 'Rp ' + grandTotal.toLocaleString('id-ID');
    document.getElementById('cart-total').innerText = formattedTotal;
    document.getElementById('cart-grand-total').innerText = formattedTotal;
    document.getElementById('empty-state').style.display = count === 0 ? 'block' : 'none';
}

function showPaymentModal() {
    if(Object.keys(cart).length < 3) {
        return Swal.fire({ icon: 'info', title: 'Syarat Transaksi', text: 'Minimal pembelian 3 jenis produk berbeda (Ketentuan NIM).' });
    }
    
    const modal = new bootstrap.Modal(document.getElementById('paymentModal'));
    document.getElementById('modal-total-display').innerText = 'Rp ' + grandTotal.toLocaleString('id-ID');
    document.getElementById('cash-input').value = '';
    document.getElementById('change-display').innerText = 'Rp 0';
    document.getElementById('btn-process').disabled = true;
    modal.show();
}

document.getElementById('cash-input').addEventListener('input', function() {
    let cash = parseInt(this.value) || 0;
    let change = cash - grandTotal;
    
    let changeEl = document.getElementById('change-display');
    let btn = document.getElementById('btn-process');
    
    if(change >= 0) {
        changeEl.innerText = 'Rp ' + change.toLocaleString('id-ID');
        changeEl.className = 'fw-bold fs-4 text-success';
        btn.disabled = false;
    } else {
        changeEl.innerText = 'Kurang Rp ' + Math.abs(change).toLocaleString('id-ID');
        changeEl.className = 'fw-bold fs-4 text-danger';
        btn.disabled = true;
    }
});
</script>
@endsection