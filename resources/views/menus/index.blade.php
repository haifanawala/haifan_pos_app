@extends('layouts.app')

@section('title', 'Daftar Menu')

@section('content')
<div class="container mt-4">
    <div class="card shadow-lg border-primary">
        <div class="card-header bg-primary text-white">
            <h4 class="text-center mb-4">📋 Daftar Menu</h4>
        </div>
        <div class="card-body">
            <a href="{{ route('menus.create') }}" class="btn btn-success mb-3">+ Tambah Menu</a>
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th class="text-center">No</th>
                            <th>Nama Menu</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($menus as $index => $menu)
                            <tr class="table-light">
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="fw-bold">{{ $menu->name }}</td>
                                <td>
                                    @if($menu->category == 'makanan')
                                        <span class="badge bg-primary">Makanan</span>
                                    @else
                                        <span class="badge bg-info">Minuman</span>
                                    @endif
                                </td>
                                <td class="text-success fw-bold">Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                                <td>{{ $menu->description ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('menus.show', $menu) }}" class="btn btn-info btn-sm">Lihat</a>
                                    <a href="{{ route('menus.edit', $menu) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('menus.destroy', $menu) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus menu ini?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center alert alert-warning">Belum ada menu.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
