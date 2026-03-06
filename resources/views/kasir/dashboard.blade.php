@extends('layouts.app')

@section('content')
<ul class="nav nav-pills mb-4 shadow-sm p-2 bg-white rounded-pill justify-content-center">
    <li class="nav-item">
        <button class="nav-link active fw-bold" data-bs-toggle="pill" data-bs-target="#tab-tambah">
            <i class="fas fa-plus-circle me-1"></i> Tambah Pesanan
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link fw-bold" data-bs-toggle="pill" data-bs-target="#tab-daftar" onclick="loadOrders()">
            <i class="fas fa-list me-1"></i> Daftar Pesanan
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link fw-bold" data-bs-toggle="pill" data-bs-target="#tab-pengeluaran">
            <i class="fas fa-wallet me-1"></i> Tambah Pengeluaran
        </button>
    </li>
</ul>

<div class="tab-content">
    <div class="tab-pane fade show active" id="tab-tambah">
        <div class="row">
            <div class="col-md-8">
                <h4 class="mb-3 fw-bold text-dark text-uppercase">Daftar Menu</h4>
                @foreach($menus as $category => $items)
                    <h5 class="mt-4 mb-3 border-start border-danger border-4 ps-2">{{ ucwords(str_replace('_', ' ', $category)) }}</h5>
                    <div class="row g-3">
                        @foreach($items as $menu)
                        <div class="col-md-4">
                            <div class="card card-menu h-100 shadow-sm border-0 overflow-hidden" onclick="addToCart({{ $menu->id }}, '{{ $menu->name }}', {{ $menu->price }})" style="cursor: pointer;">
                                <div style="height: 120px; overflow: hidden; background-color: #eee;">
                                    @if($menu->image)
                                        <img src="{{ asset('storage/menus/' . $menu->image) }}" class="card-img-top w-100 h-100" style="object-fit: cover;" alt="{{ $menu->name }}">
                                    @else
                                        <div class="d-flex align-items-center justify-content-center h-100 text-muted">
                                            <i class="fas fa-image fa-2x"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="card-body p-2 text-center">
                                    <h6 class="fw-bold mb-1" style="font-size: 0.9rem;">{{ $menu->name }}</h6>
                                    <p class="text-danger fw-bold mb-0 small">Rp {{ number_format($menu->price, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endforeach
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0 sticky-top" style="top: 80px;">
                    <div class="card-header bg-dark text-white fw-bold">Keranjang</div>
                    <div class="card-body p-0" style="max-height: 400px; overflow-y: auto;">
                        <table class="table table-hover mb-0">
                            <tbody id="cart-items"></tbody>
                        </table>
                    </div>
                    <div class="card-footer bg-white border-top-0">
                        <input type="number" id="table_number" class="form-control mb-2" placeholder="Nomor Meja">
                        <div class="d-flex justify-content-between mb-3 fw-bold h5 text-danger">
                            <span>Total</span>
                            <span id="grand-total">Rp 0</span>
                        </div>
                        <div class="row g-2">
                            <div class="col-6"><button onclick="resetCart()" class="btn btn-outline-secondary w-100">Reset</button></div>
                            <div class="col-6"><button onclick="submitOrder()" class="btn btn-danger w-100">Simpan</button></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="tab-pane fade" id="tab-daftar">
        <div class="card border-0 shadow-sm p-4">
            <h4 class="fw-bold mb-4">Pesanan Hari Ini</h4>
            <div id="orders-table-container">
                <p class="text-center text-muted">Memuat data...</p>
            </div>
        </div>
    </div>

    <div class="tab-pane fade" id="tab-pengeluaran">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm p-4 text-center">
                    <i class="fas fa-file-invoice-dollar fa-3x text-danger mb-3"></i>
                    <h4 class="fw-bold mb-3">Catat Pengeluaran</h4>
                    <div class="text-start mb-3">
                        <label class="form-label text-muted small fw-bold">Keterangan</label>
                        <input type="text" id="exp-desc" class="form-control" placeholder="Contoh: Beli Gas 3kg">
                    </div>
                    <div class="text-start mb-3">
                        <label class="form-label text-muted small fw-bold">Nominal (Rp)</label>
                        <input type="number" id="exp-amount" class="form-control" placeholder="0">
                    </div>
                    <button onclick="submitExpense()" class="btn btn-danger w-100 py-2 fw-bold">SIMPAN PENGELUARAN</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalBayar" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-danger text-white border-0">
                <h5 class="modal-title fw-bold"><i class="fas fa-cash-register me-2"></i>Pembayaran</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <p class="text-muted mb-1 small fw-bold text-uppercase">Total Tagihan</p>
                <h2 class="fw-bold text-danger mb-4" id="display-total-tagihan">Rp 0</h2>
                
                <input type="hidden" id="pay-order-id">
                <input type="hidden" id="pay-total-raw">

                <div class="text-start mb-3">
                    <label class="form-label fw-bold small text-muted">METODE PEMBAYARAN</label>
                    <select id="pay-method" class="form-select form-select-lg" onchange="toggleCashInput()">
                        <option value="cash">TUNAI (CASH)</option>
                        <option value="qris">QRIS</option>
                        <option value="transfer">TRANSFER</option>
                    </select>
                </div>

                <div id="group-cash" class="text-start transition-element">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">UANG DITERIMA (RP)</label>
                        <input type="number" id="input-bayar" class="form-control form-control-lg border-danger" placeholder="Masukkan angka..." oninput="hitungKembalian()">
                    </div>
                    <div class="card bg-light border-0">
                        <div class="card-body p-3 d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-muted small">KEMBALIAN</span>
                            <h4 class="fw-bold mb-0" id="display-kembalian">Rp 0</h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 d-flex">
                <button type="button" class="btn btn-light fw-bold" data-bs-dismiss="modal">BATAL</button>
                <button type="button" onclick="prosesBayarAkhir()" class="btn btn-danger btn-lg flex-grow-1 fw-bold shadow">LUNASKAN PESANAN</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    let cart = [];

    // --- FUNGSI KERANJANG ---
    function addToCart(id, name, price) {
        let item = cart.find(i => i.id === id);
        if (item) { item.qty++; } else { cart.push({ id, name, price, qty: 1 }); }
        renderCart();
        const Toast = Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 1000 });
        Toast.fire({ icon: 'success', title: name + ' ditambah' });
    }

    function renderCart() {
        let html = '';
        let total = 0;
        cart.forEach((item, index) => {
            let subtotal = item.price * item.qty;
            total += subtotal;
            html += `<tr>
                <td class="ps-3 border-0"><small class="fw-bold">${item.name}</small></td>
                <td class="border-0"><input type="number" class="form-control form-control-sm" style="width:55px" value="${item.qty}" min="1" onchange="updateQty(${index}, this.value)"></td>
                <td class="text-end pe-3 border-0"><small>Rp ${subtotal.toLocaleString('id-ID')}</small></td>
            </tr>`;
        });
        $('#cart-items').html(html || '<tr><td colspan="3" class="text-center py-4 text-muted">Belum ada pesanan</td></tr>');
        $('#grand-total').text('Rp ' + total.toLocaleString('id-ID'));
    }

    function updateQty(index, val) {
        if(val < 1) val = 1;
        cart[index].qty = parseInt(val);
        renderCart();
    }

    function resetCart() {
        cart = [];
        renderCart();
        $('#table_number').val('');
    }

    function submitOrder() {
        let tableNum = $('#table_number').val();
        if (cart.length === 0 || !tableNum) {
            Swal.fire('Opps!', 'Pilih menu dan isi nomor meja!', 'warning');
            return;
        }
        $.ajax({
            url: "/kasir/order",
            method: "POST",
            data: {
                table_number: tableNum,
                total_price: cart.reduce((a, b) => a + (b.price * b.qty), 0),
                items: cart
            },
            success: function(res) {
                Swal.fire('Berhasil!', res.message, 'success');
                resetCart();
            }
        });
    }

    // --- FUNGSI DAFTAR PESANAN & PEMBAYARAN ---
    function loadOrders() {
        $.get("/kasir/orders-today", function(data) {
            $('#orders-table-container').html(data);
        });
    }

    // Fungsi Utama Pembayaran
    function payOrder(id, total) {
        // Jika total tidak dikirim lewat onclick, maka fungsi ini akan macet.
        // Pastikan di tabel pesanan sudah payOrder(id, total_price)
        $('#pay-order-id').val(id);
        $('#pay-total-raw').val(total);
        $('#display-total-tagihan').text('Rp ' + total.toLocaleString('id-ID'));
        $('#input-bayar').val('');
        $('#display-kembalian').text('Rp 0').removeClass('text-success text-danger');
        
        var modalElement = document.getElementById('modalBayar');
        var myModal = new bootstrap.Modal(modalElement);
        myModal.show();
    }

    function toggleCashInput() {
        if ($('#pay-method').val() === 'cash') { $('#group-cash').slideDown(); } 
        else { $('#group-cash').slideUp(); }
    }

    function hitungKembalian() {
        const total = parseInt($('#pay-total-raw').val()) || 0;
        const bayar = parseInt($('#input-bayar').val()) || 0;
        const kembali = bayar - total;

        if (kembali >= 0) {
            $('#display-kembalian').text('Rp ' + kembali.toLocaleString('id-ID')).addClass('text-success').removeClass('text-danger');
        } else {
            $('#display-kembalian').text('Uang Kurang').addClass('text-danger').removeClass('text-success');
        }
    }

    function prosesBayarAkhir() {
        const id = $('#pay-order-id').val();
        const total = parseInt($('#pay-total-raw').val());
        const method = $('#pay-method').val();
        const bayar = parseInt($('#input-bayar').val()) || 0;

        // Validasi input
        if (method === 'cash' && bayar < total) {
            Swal.fire('Opps!', 'Uang pembayaran kurang!', 'error');
            return;
        }

        // Pastikan kita mengambil token CSRF yang benar
        const token = $('meta[name="csrf-token"]').attr('content');

        $.ajax({
            url: `/kasir/pay/${id}`,
            method: "POST",
            data: {
                _token: token, // Kirim token di dalam data
                payment_method: method,
                amount_paid: bayar
            },
            success: function(res) {
                // Cara menutup modal yang lebih aman untuk BS5
                const modalElement = document.getElementById('modalBayar');
                const modalInstance = bootstrap.Modal.getInstance(modalElement);
                if (modalInstance) {
                    modalInstance.hide();
                }

                Swal.fire({
                    title: 'Lunas!',
                    text: method === 'cash' ? 'Kembalian: Rp ' + (bayar - total).toLocaleString('id-ID') : 'Pembayaran Berhasil',
                    icon: 'success'
                }).then(() => {
                    loadOrders(); // Refresh tabel
                });
            },
            error: function(xhr) {
                console.error(xhr.responseText); // Lihat detail error di console jika gagal
                Swal.fire('Gagal!', 'Terjadi kesalahan saat memproses pembayaran', 'error');
            }
        });
    }

    // --- FUNGSI PENGELUARAN ---
    function submitExpense() {
        let desc = $('#exp-desc').val();
        let amount = $('#exp-amount').val();
        if(!desc || !amount) { Swal.fire('Peringatan', 'Isi data!', 'warning'); return; }

        $.post("/kasir/expense", { description: desc, amount: amount }, function(res) {
            Swal.fire('Tersimpan!', res.message, 'success');
            $('#exp-desc').val(''); $('#exp-amount').val('');
        });
    }
</script>
@endsection