<table class="table table-striped align-middle">
    <thead class="table-dark">
        <tr>
            <th>No Meja</th>
            <th>Pesanan</th>
            <th>Total Bayar</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($orders as $order)
        <tr>
            <td><strong>{{ $order->table_number }}</strong></td>
            <td>
                @foreach($order->items as $item)
                    <small>{{ $item->menu->name }} (x{{ $item->quantity }})</small><br>
                @endforeach
            </td>
            <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
            <td>
                @if($order->status == 'completed' || $order->status == 'paid')
                    <span class="badge bg-success">Sudah Bayar</span>
                @else
                    <span class="badge bg-warning text-dark">Belum Bayar</span>
                @endif
            </td>
            <td>
                @if($order->status == 'pending')
                {{-- KUNCINYA DI SINI: Tambahkan $order->total_price sebagai parameter kedua --}}
                <button onclick="payOrder({{ $order->id }}, {{ $order->total_price }})" class="btn btn-sm btn-primary fw-bold">
                    <i class="fas fa-money-bill-wave me-1"></i> Bayar
                </button>
                @else
                <span class="text-muted small fw-bold">
                    <i class="fas fa-check-circle text-success"></i> {{ strtoupper($order->payment_method ?? 'LUNAS') }}
                </span>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>