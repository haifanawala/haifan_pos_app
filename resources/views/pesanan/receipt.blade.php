@extends('layouts.app')
@section('title', 'Receipt Pesanan')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white text-center">
                    <h4>🧾 Receipt Pesanan #{{ $order->id }}</h4>
                </div>
                <div class="card-body">
                    <p><strong>Nama Pelanggan:</strong> {{ $order->customer_name ?: 'Tidak diketahui' }}</p>
                    <p><strong>Nomor Meja:</strong> {{ $order->table_number ?: 'Tidak diketahui' }}</p>
                    <p><strong>Tanggal:</strong> {{ $order->created_at ? $order->created_at->format('d/m/Y H:i') : 'N/A' }}</p>
                    <hr>
                    <h6>Detail Menu:</h6>
                    <ul class="list-group mb-3">
                        @forelse($order->orderItems as $item)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $item->menu->name }} ({{ $item->quantity }}x)
                                <span class="badge bg-primary rounded-pill">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                            </li>
                        @empty
                            <li class="list-group-item">Belum ada menu yang dipesan untuk pesanan ini.</li>
                        @endforelse
                    </ul>
                    <h5 class="text-end">Total Harga: Rp {{ number_format($order->total_price, 0, ',', '.') }}</h5>
                    <div class="text-center mt-3">
                        <button onclick="window.print()" class="btn btn-success">🖨️ Print Receipt</button>
                       <a href="{{ route('pesanan.show', ['pesanan' => $order->id]) }}" class="btn btn-secondary">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        .btn, .card-header {
            display: none;
        }
        .container {
            max-width: none;
        }
    }
</style>
@endsection
