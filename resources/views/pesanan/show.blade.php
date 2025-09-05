@extends('layouts.app')
@section('title', 'Detail Pesanan')

@section('content')
<div class="container mt-4">
    <div class="card shadow-lg border-primary">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">📦 Detail Pesanan #{{ $order->id }}</h4>
            <a href="{{ route('pesanan.index') }}" class="btn btn-light btn-sm float-end">Kembali</a>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <div class="alert alert-info">
                        <strong>Nama Pelanggan:</strong> {{ $order->customer_name ?: 'Tidak diketahui' }}
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="alert alert-success">
                        <strong>Nomor Meja:</strong> {{ $order->table_number ?: 'Tidak diketahui' }}
                    </div>
                </div>
            </div>
            <hr class="my-4">
            <h6 class="text-primary mb-3">Detail Menu:</h6>
            <ul class="list-group mb-3">
                @forelse($order->orderItems as $item)
                    <li class="list-group-item d-flex justify-content-between align-items-center list-group-item-action">
                        <div>
                            <strong>{{ $item->menu->name }}</strong> <span class="badge bg-secondary">{{ $item->quantity }}x</span>
                        </div>
                        <span class="badge bg-success rounded-pill fs-6">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                    </li>
                @empty
                    <li class="list-group-item list-group-item-warning">Belum ada menu yang dipesan untuk pesanan ini.</li>
                @endforelse
            </ul>
            <div class="alert alert-warning">
                <h5 class="alert-heading">Total Harga: Rp {{ number_format($order->total_price, 0, ',', '.') }}</h5>
            </div>
            <small class="text-muted">Dibuat pada: {{ $order->created_at ? $order->created_at->format('d/m/Y H:i') : 'N/A' }}</small>
        </div>
    </div>
</div>
@endsection
