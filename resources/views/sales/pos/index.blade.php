@extends('layouts.app')

@section('title', 'Point of Sale (POS) & Rakit PC')

@section('content')
@if(session('warning'))
    <div class="mb-4 rounded-xl bg-amber-50 border border-amber-300 p-4 text-xs text-amber-800 flex items-center justify-between shadow-sm">
        <div>
            <i class="fa-solid fa-triangle-exclamation mr-2 text-amber-600"></i>
            <span class="font-semibold">{{ session('warning') }}</span>
        </div>
    </div>
@endif

@if(session('success'))
    <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-300 p-4 text-xs text-emerald-800 flex items-center justify-between shadow-sm">
        <div>
            <i class="fa-solid fa-circle-check mr-2 text-emerald-600"></i>
            <span class="font-semibold">{{ session('success') }}</span>
        </div>
    </div>
@endif

@if($errors->any())
    <div class="mb-4 rounded-xl bg-red-50 border border-red-300 p-4 text-xs text-red-700 shadow-sm">
        <ul class="list-disc pl-5 space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Katalog Produk (Kiri) -->
    <div class="lg:col-span-2 space-y-4">
        <div class="bg-white p-4 rounded-xl shadow-sm border flex justify-between items-center">
            <div>
                <h1 class="text-lg font-bold text-gray-800">Katalog Produk & Komponen PC</h1>
                <p class="text-xs text-gray-500">Pilih produk ritel atau rakitan PC untuk dimasukkan ke keranjang</p>
            </div>
            <input type="text" id="searchProduct" placeholder="Cari barang / kode SKU..." onkeyup="filterProducts()" class="border p-2 rounded-lg text-xs w-60">
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 gap-3" id="productGrid">
            @foreach($products as $p)
            <div class="product-card bg-white p-3 rounded-xl border shadow-sm hover:border-blue-500 transition cursor-pointer flex flex-col justify-between"
                 data-name="{{ strtolower($p->product_name) }}" data-code="{{ strtolower($p->product_code) }}"
                 onclick="addToCart({{ json_encode($p) }})">
                <div>
                    <div class="flex justify-between items-start mb-1">
                        <span class="text-[10px] font-mono text-blue-600 font-bold">{{ $p->product_code }}</span>
                        @if($p->has_sn)
                            <span class="bg-purple-100 text-purple-700 font-bold px-1.5 py-0.5 rounded text-[9px]">SN (Stok: {{ $p->serials->count() }})</span>
                        @endif
                    </div>
                    <h4 class="font-bold text-xs text-gray-800 line-clamp-2 mb-1">{{ $p->product_name }}</h4>
                    <span class="text-[10px] bg-gray-100 text-gray-600 px-1.5 py-0.5 rounded">{{ $p->category->category_name }}</span>
                </div>
                <div class="mt-3 flex justify-between items-center border-t pt-2">
                    <span class="font-bold text-xs text-green-700">Rp {{ number_format($p->sell_price, 0, ',', '.') }}</span>
                    <button type="button" class="bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white p-1 rounded-lg transition text-xs">
                        <i class="fa-solid fa-cart-plus"></i>
                    </button>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Keranjang Penjualan (Kanan) -->
    <div class="bg-white p-5 rounded-xl shadow-sm border flex flex-col justify-between h-[calc(100vh-120px)] sticky top-4">
        <form action="{{ route('pos.store') }}" method="POST" id="posForm" class="flex flex-col h-full justify-between space-y-3 overflow-hidden">
            @csrf
            <div class="flex flex-col flex-1 overflow-hidden">
                <div class="border-b pb-3 mb-3 space-y-2 shrink-0">
                    <h3 class="font-bold text-gray-800 text-base">Keranjang Transaksi</h3>

                    <!-- Dropdown Pelanggan CRM -->
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Pelanggan Terdaftar (CRM)</label>
                        <select name="customer_id" id="crmCustomerSelect" onchange="syncCrmCustomer(this)"
                            class="w-full border border-slate-300 bg-slate-50 p-1.5 rounded text-xs font-semibold text-slate-700 focus:outline-none focus:border-emerald-600">
                            <option value="" data-name="Umum">-- Pelanggan Umum / Walk-in --</option>
                            @foreach($customers as $cust)
                                <option value="{{ $cust->customer_id }}" data-name="{{ $cust->name }}">
                                    {{ $cust->customer_code }} - {{ $cust->name }} ({{ $cust->segment }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Nama Manual / Otomatis & Metode Bayar -->
                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" name="customer_name" id="customerNameInput" placeholder="Nama Pelanggan" value="Umum" required
                            class="border border-slate-300 p-1.5 rounded text-xs font-bold focus:outline-none focus:border-emerald-600">
                        <select name="payment_method" required
                            class="border border-slate-300 p-1.5 rounded text-xs font-bold focus:outline-none focus:border-emerald-600">
                            <option value="Cash">Cash (Tunai)</option>
                            <option value="QRIS">QRIS</option>
                            <option value="Transfer">Transfer Bank</option>
                            <option value="EDC">Mesin EDC</option>
                        </select>
                    </div>
                </div>

                <!-- List Item Keranjang -->
                <div id="cartList" class="space-y-3 overflow-y-auto flex-1 pr-1">
                    <div id="emptyCart" class="text-center py-10 text-gray-400 text-xs">
                        Keranjang masih kosong.<br>Klik item produk di sebelah kiri untuk menambahkan.
                    </div>
                </div>
            </div>

            <!-- Subtotal, Diskon, Total & Button Checkout -->
            <div class="border-t border-slate-200 pt-3 space-y-2.5 bg-white shrink-0">
                <div class="flex justify-between text-xs text-slate-600">
                    <span>Subtotal</span>
                    <span id="subtotalDisplay" class="font-semibold">Rp 0</span>
                </div>

                <div>
                    <label for="discountInput" class="block text-[10px] font-bold text-slate-600 uppercase mb-1">
                        Diskon Khusus (Rp)
                    </label>
                    <input type="number"
                           name="discount"
                           id="discountInput"
                           min="0"
                           value="0"
                           oninput="updateGrandTotal()"
                           placeholder="0"
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold focus:border-blue-500 focus:outline-none">
                    <p id="discountWarning" class="hidden text-[11px] text-amber-600 font-semibold mt-1">
                        <i class="fa-solid fa-triangle-exclamation mr-1"></i> Diskon di atas 10% akan dikirim ke Otorisasi Manager.
                    </p>
                </div>

                <div class="flex justify-between items-center pt-1 border-t">
                    <span class="text-xs font-bold text-gray-600 uppercase">Total Bayar:</span>
                    <span id="grandTotal" class="text-xl font-extrabold text-green-700">Rp 0</span>
                </div>

                <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2.5 rounded-lg text-xs transition flex justify-center items-center space-x-2">
                    <i class="fa-solid fa-print"></i>
                    <span>Proses & Cetak Nota</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
let cart = {};
let currentSubtotal = 0;

function filterProducts() {
    const q = document.getElementById('searchProduct').value.toLowerCase();
    document.querySelectorAll('.product-card').forEach(card => {
        const name = card.dataset.name;
        const code = card.dataset.code;
        card.style.display = (name.includes(q) || code.includes(q)) ? 'flex' : 'none';
    });
}

function addToCart(product) {
    if (cart[product.product_id]) {
        cart[product.product_id].qty++;
    } else {
        cart[product.product_id] = {
            id: product.product_id,
            code: product.product_code,
            name: product.product_name,
            price: parseFloat(product.sell_price),
            has_sn: product.has_sn,
            serials: product.serials || [],
            qty: 1,
            selected_serials: []
        };
    }
    renderCart();
}

function removeFromCart(id) {
    delete cart[id];
    renderCart();
}

function renderCart() {
    const container = document.getElementById('cartList');
    container.innerHTML = '';
    let total = 0;
    let keys = Object.keys(cart);

    if (keys.length === 0) {
        container.innerHTML = '<div class="text-center py-10 text-gray-400 text-xs">Keranjang masih kosong.<br>Klik item produk di sebelah kiri untuk menambahkan.</div>';
        currentSubtotal = 0;
        updateGrandTotal();
        return;
    }

    keys.forEach((id, idx) => {
        const item = cart[id];
        const itemTotal = item.price * item.qty;
        total += itemTotal;

        let snHtml = '';
        if (item.has_sn) {
            snHtml = `<div class="mt-2 space-y-1">
                <label class="block text-[10px] font-bold text-purple-700">Pilih Serial Number (SN):</label>`;
            for (let i = 0; i < item.qty; i++) {
                let options = item.serials.map(s => `<option value="${s.serial_id}">${s.serial_number}</option>`).join('');
                snHtml += `
                    <select name="cart[${idx}][serial_ids][]" required class="w-full border p-1 rounded text-[11px] font-mono bg-purple-50">
                        <option value="">-- Pilih SN Unit #${i+1} --</option>
                        ${options}
                    </select>`;
            }
            snHtml += `</div>`;
        }

        const div = document.createElement('div');
        div.className = 'border p-3 rounded-lg bg-gray-50 text-xs space-y-1 relative';
        div.innerHTML = `
            <div class="flex justify-between items-start">
                <div class="font-bold text-gray-800 pr-4">${item.name}</div>
                <button type="button" onclick="removeFromCart(${id})" class="text-red-500 font-bold hover:text-red-700">&times;</button>
            </div>
            <input type="hidden" name="cart[${idx}][product_id]" value="${item.id}">
            <input type="hidden" name="cart[${idx}][sell_price]" value="${item.price}">
            <input type="hidden" name="cart[${idx}][qty]" value="${item.qty}">
            <div class="flex justify-between items-center text-gray-600 text-[11px]">
                <span>Qty: <b>${item.qty}</b> x Rp ${item.price.toLocaleString('id-ID')}</span>
                <span class="font-bold text-gray-800">Rp ${itemTotal.toLocaleString('id-ID')}</span>
            </div>
            ${snHtml}
        `;
        container.appendChild(div);
    });

    currentSubtotal = total;
    updateGrandTotal();
}

function updateGrandTotal() {
    const discountInput = document.getElementById('discountInput');
    const warningEl = document.getElementById('discountWarning');
    const subtotalEl = document.getElementById('subtotalDisplay');
    const totalEl = document.getElementById('grandTotal');

    let discount = parseFloat(discountInput?.value || 0);
    if (isNaN(discount) || discount < 0) discount = 0;

    const grandTotal = Math.max(0, currentSubtotal - discount);
    const discountPercent = currentSubtotal > 0 ? (discount / currentSubtotal) * 100 : 0;

    if (subtotalEl) {
        subtotalEl.textContent = 'Rp ' + currentSubtotal.toLocaleString('id-ID');
    }
    if (totalEl) {
        totalEl.textContent = 'Rp ' + grandTotal.toLocaleString('id-ID');
    }

    if (warningEl) {
        if (discountPercent > 10) {
            warningEl.classList.remove('hidden');
        } else {
            warningEl.classList.add('hidden');
        }
    }
}

function syncCrmCustomer(select) {
    const selectedOption = select.options[select.selectedIndex];
    const nameInput = document.getElementById('customerNameInput');
    const custName = selectedOption.getAttribute('data-name') || 'Umum';

    nameInput.value = custName;
    if (select.value !== '') {
        nameInput.setAttribute('readonly', true);
        nameInput.classList.add('bg-slate-100', 'text-slate-500');
    } else {
        nameInput.removeAttribute('readonly');
        nameInput.classList.remove('bg-slate-100', 'text-slate-500');
        nameInput.focus();
    }
}
</script>
@endsection