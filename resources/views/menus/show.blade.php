@extends('layouts.app')

@section('title', 'Detail Menu')

@section('content')
<div class="card">
    <div class="card-header bg-dark text-white">
        <h4>📋 Detail Menu</h4>
        <a href="{{ route('menus.index') }}" class="btn btn-secondary btn-sm float-end">Kembali</a>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-8">
                <h5>{{ $menu->name }}</h5>
                <p class="text-muted">{{ $menu->description ?? 'Tidak ada deskripsi' }}</p>
                <p>
                    <strong>Kategori:</strong>
                    @if($menu->category == 'makanan')
                        <span class="badge bg-primary">Makanan</span>
                    @else
                        <span class="badge bg-info">Minuman</span>
                    @endif
                </p>
                <p><strong>Harga:</strong> Rp {{ number_format($menu->price, 0, ',', '.') }}</p>
            </div>
            <div class="col-md-4 text-end">
                <a href="{{ route('menus.edit', $menu) }}" class="btn btn-warning">Edit</a>
                <form action="{{ route('menus.destroy', $menu) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin hapus menu ini?')">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
