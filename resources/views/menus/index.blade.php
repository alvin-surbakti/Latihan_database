@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 fw-bold mb-0 text-dark">
            <i class="fas fa-utensils me-2 text-warning"></i> Manajemen Daftar Menu
        </h1>
        <a href="{{ route('menus.create') }}" class="btn btn-premium shadow px-4 py-2 rounded-3">
            <i class="fas fa-plus me-2"></i> Tambah Menu
        </a>
    </div>

    <div class="card-premium">
        <div class="card-header border-0 bg-dark text-warning py-3 rounded-top-4 d-flex align-items-center" 
            style="gap: 10px;">
            <div class="d-flex align-items-center justify-content-center bg-warning bg-opacity-10 rounded-circle p-2" 
                style="width: 38px; height: 38px;">
                <i class="fas fa-list-alt text-warning" style="font-size: 1.2rem;"></i>
            </div>
            <h5 class="mb-0 fw-semibold">Data Menu Makanan & Minuman</h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0 text-center">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama Menu</th>
                            <th>Foto</th>
                            <th>Harga</th>
                            <th width="20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($menus as $menu)
                        <tr class="align-middle hover-row">
                            <td class="fw-semibold text-muted">{{ $loop->iteration }}</td>
                            <td class="fw-semibold text-dark">{{ $menu->nama_menu }}</td>
                            <td>
                                @if($menu->foto)
                                    <img src="{{ asset('storage/'.$menu->foto) }}"
                                        width="70"
                                        class="img-thumbnail rounded-3 shadow-sm border-0">
                                @else
                                    <span class="badge bg-light text-dark">Tidak ada</span>
                                @endif
                            </td>
                            <td class="fw-semibold text-warning">
                                Rp {{ number_format($menu->harga, 2, ',', '.') }}
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('menus.edit', $menu->id) }}"
                                    class="btn btn-sm btn-edit d-flex align-items-center px-3 py-1 rounded-3">
                                        <i class="fas fa-pen me-1"></i> Edit
                                    </a>
                                    <form action="{{ route('menus.destroy', $menu->id) }}" method="POST"
                                        onsubmit="return confirm('Yakin hapus data ini?')" class="m-0 p-0">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-delete d-flex align-items-center px-3 py-1 rounded-3">
                                            <i class="fas fa-trash me-1"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-4 text-muted">
                                <em>Belum ada data menu. Silakan tambahkan menu baru!</em>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    :root {
        --primary-gold: #f6b800;
        --primary-dark: #1f1f1f;
    }

    .hover-row:hover {
        background-color: rgba(212,175,55,0.05);
        transition: all 0.25s ease-in-out;
    }

    .table thead th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        background-color: var(--primary-dark);
        color: var(--primary-gold);
        border-bottom: 2px solid var(--primary-gold);
    }

    .table tbody td {
        border-color: rgba(0,0,0,0.05);
    }

    .btn-edit {
        background-color: #212529;
        color: #f8f9fa;
        border: 1px solid #ffc107;
    }

    .btn-edit:hover {
        background-color: #ffc107;
        color: #000;
    }

    .btn-delete {
        background-color: transparent;
        color: #dc3545;
        border: 1px solid #dc3545;
    }

    .btn-delete:hover {
        background-color: #dc3545;
        color: #fff;
    }

    .btn-premium {
        background-color: var(--primary-gold);
        color: #212529;
        font-weight: 600;
        border: none;
    }

    .btn-premium:hover {
        background-color: #c59c00;
        color: #fff;
    }
</style>
@endpush
@endsection
