@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="fw-bold text-uppercase">Dashboard Admin - Mie Ayam Sukarasa</h4>
            <p class="text-muted">Ringkasan data keuangan dan performa menu hari ini.</p>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-success text-white">
                <div class="card-body p-4">
                    <h6 class="small text-uppercase opacity-75">Pemasukan Hari Ini</h6>
                    <h3 class="fw-bold mb-0">Rp {{ number_format($pemasukan_hari_ini ?? 0, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-danger text-white">
                <div class="card-body p-4">
                    <h6 class="small text-uppercase opacity-75">Pengeluaran Hari Ini</h6>
                    <h3 class="fw-bold mb-0">Rp {{ number_format($pengeluaran_hari_ini ?? 0, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-primary text-white">
                <div class="card-body p-4">
                    <h6 class="small text-uppercase opacity-75">Saldo Bersih</h6>
                    <h3 class="fw-bold mb-0">Rp {{ number_format($saldo_bersih ?? 0, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-dark text-white">
                <div class="card-body p-4">
                    <h6 class="small text-uppercase opacity-75">Total Saldo</h6>
                    <h3 class="fw-bold mb-0">Rp {{ number_format($total_saldo ?? 0, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8 mb-4">
            <div class="card border-0 shadow-sm p-4 h-100">
                <h5 class="fw-bold mb-3"><i class="fas fa-chart-line me-2 text-danger"></i>Grafik Penjualan 30 Hari</h5>
                <hr>
                <div style="height: 300px;"><canvas id="salesChart"></canvas></div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm p-4 h-100">
                <h5 class="fw-bold mb-3"><i class="fas fa-fire me-2 text-warning"></i>Menu Terlaris</h5>
                <hr>
                <ul class="list-group list-group-flush">
                    @if(isset($top_menus))
                        @foreach($top_menus as $item)
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 border-light">
                            <span class="fw-semibold">{{ $item->menu->name ?? 'Menu' }}</span>
                            <span class="badge bg-danger rounded-pill px-3">{{ $item->total_qty }} Porsi</span>
                        </li>
                        @endforeach
                    @endif
                </ul>
            </div>
        </div>
        <div class="row mt-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm p-4">
                    <h5 class="fw-bold mb-3"><i class="fas fa-balance-scale me-2 text-primary"></i>Rekap Keuangan Harian</h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Pemasukan (Kotor)</th>
                                    <th>Pengeluaran</th>
                                    <th>Laba Bersih</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($rekap_harian as $rekap)
                                <tr id="row-{{ $rekap->tanggal }}">
                                    <td class="fw-bold">{{ \Carbon\Carbon::parse($rekap->tanggal)->translatedFormat('d F Y') }}</td>
                                    
                                    {{-- Sesuai dengan nama di Controller --}}
                                    <td class="text-success fw-bold">
                                        Rp {{ number_format($rekap->total_pemasukan, 0, ',', '.') }}
                                    </td>
                                    
                                    <td class="text-danger">
                                        Rp {{ number_format($rekap->total_pengeluaran, 0, ',', '.') }}
                                    </td>
                                    
                                    <td class="fw-bold {{ $rekap->laba_bersih >= 0 ? 'text-primary' : 'text-danger' }}">
                                        Rp {{ number_format($rekap->laba_bersih, 0, ',', '.') }}
                                        @if($rekap->laba_bersih < 0)
                                            <small class="badge bg-danger ms-1">Rugi</small>
                                        @endif
                                    </td>
                                    
                                    <td class="text-center">
                                        <button onclick="deleteRekap('{{ $rekap->tanggal }}')" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Belum ada data keuangan untuk ditampilkan.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const labels = {!! json_encode($labels ?? []) !!};
    const dataChart = {!! json_encode($data_chart ?? []) !!};
    new Chart(document.getElementById('salesChart'), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Pemasukan',
                data: dataChart,
                borderColor: '#dc2626',
                fill: true,
                tension: 0.4
            }]
        }
    });
    function deleteRekap(date) {
        Swal.fire({
            title: 'Hapus Rekap?',
            text: "Semua data pesanan pada tanggal " + date + " akan dihapus permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "/admin/rekap-delete/" + date,
                    method: "DELETE",
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(res) {
                        Swal.fire('Terhapus!', res.message, 'success');
                        $(`#row-${date}`).remove(); // Hapus baris dari tabel tanpa refresh
                    },
                    error: function() {
                        Swal.fire('Gagal!', 'Terjadi kesalahan saat menghapus data', 'error');
                    }
                });
            }
        });
    }
</script>
@endsection