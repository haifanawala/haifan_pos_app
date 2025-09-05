@extends('layouts.app')
@section('title', 'Daftar Pesanan')

@section('content')
<div class="container mt-4">
    <div class="card shadow-lg border-primary">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">📦 Daftar Pesanan</h4>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @forelse($orders as $order)
                <div class="card mb-3 border-info">
                    <div class="card-header bg-info text-white">
                        <strong>Pesanan #{{ $order->id }}</strong> - {{ $order->customer_name }} (Meja {{ $order->table_number }})
                        <span class="badge bg-success float-end">Diterima</span>
                        <a href="{{ route('pesanan.show', $order) }}" class="btn btn-light btn-sm float-end me-2">Lihat Detail</a>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <h6 class="text-primary">Detail Menu:</h6>
                                <ul class="list-group">
                                    @foreach($order->orderItems as $item)
                                        <li class="list-group-item d-flex justify-content-between align-items-center list-group-item-action">
                                            <div>
                                                <strong>{{ $item->menu->name }}</strong> <span class="badge bg-secondary">{{ $item->quantity }}x</span>
                                            </div>
                                            <span class="badge bg-warning text-dark rounded-pill">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="col-md-4 text-end">
                                <div class="alert alert-danger">
                                    <h5 class="alert-heading">Total: Rp {{ number_format($order->total_price, 0, ',', '.') }}</h5>
                                </div>
                                <small class="text-muted">{{ $order->created_at ? $order->created_at->format('d/m/Y H:i') : 'N/A' }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="alert alert-warning text-center">Belum ada pesanan.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
