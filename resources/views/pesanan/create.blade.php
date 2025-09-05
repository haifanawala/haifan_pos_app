@extends('layouts.app')
@section('title', 'Form Pesanan')

@section('content')
<div class="container mt-4">
    <div class="card shadow-lg border-success">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">📝 Form Pesanan</h4>
        </div>
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form action="{{ route('pesanan.store') }}" method="POST" class="border p-4 rounded bg-light">
                @csrf
                <div class="mb-3">
                    <label for="customer_name" class="form-label fw-bold text-primary">Nama Pelanggan</label>
                    <input type="text" name="customer_name" id="customer_name" class="form-control border-primary" value="{{ old('customer_name') }}" required>
                </div>

                <div class="mb-3">
                    <label for="table_number" class="form-label fw-bold text-primary">Nomor Meja</label>
                    <input type="number" name="table_number" id="table_number" class="form-control border-primary" value="{{ old('table_number') }}" min="1" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold text-primary">Pilih Menu dan Jumlah</label>
                    <div class="row">
                        @forelse($menus as $menu)
                            <div class="col-md-6 mb-3">
                                <div class="card h-100 border-info">
                                    <div class="card-header bg-info text-white">
                                        <h6 class="card-title mb-0">{{ $menu->name }}</h6>
                                    </div>
                                    <div class="card-body">
                                        <p class="card-text">{{ $menu->description ?? '-' }}</p>
                                        <p class="text-success fw-bold fs-5">Rp {{ number_format($menu->price, 0, ',', '.') }}</p>
                                        <div class="mb-2">
                                            <label for="qty_{{ $menu->id }}" class="form-label">Jumlah</label>
                                            <input type="number" name="menus[{{ $menu->id }}]" id="qty_{{ $menu->id }}" class="form-control border-warning" min="0" value="0">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="alert alert-warning text-center">Belum ada menu tersedia.</div>
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success btn-lg">Kirim Pesanan</button>
                    <a href="{{ route('menus.index') }}" class="btn btn-secondary btn-lg">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
