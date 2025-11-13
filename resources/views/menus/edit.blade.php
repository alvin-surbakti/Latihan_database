@extends('layouts.app')

@section('content')
<style>
    :root {
        --primary-dark: #1c1c1c;
        --primary-gold: #d4af37;
        --light-bg: #f8f8f8;
    }

    .bg-premium {
        background: var(--primary-dark);
        border-bottom: 2px solid var(--primary-gold);
    }

    .btn-premium {
        background-color: var(--primary-gold);
        color: #fff;
        border: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-premium:hover {
        background-color: #c19e2e;
        box-shadow: 0 4px 12px rgba(212, 175, 55, 0.4);
        transform: translateY(-2px);
    }

    .btn-secondary {
        background-color: #2c2c2c;
        color: #fff;
        border: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-secondary:hover {
        background-color: #3b3b3b;
        transform: translateY(-2px);
    }

    .card {
        border: none;
        border-radius: 1rem;
        box-shadow: 0 8px 24px rgba(0,0,0,0.08);
        background-color: #fff;
    }

    .card:hover {
        box-shadow: 0 12px 28px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }

    .card-header {
        background-color: var(--primary-dark);
        color: var(--primary-gold);
        border-bottom: 1px solid rgba(212,175,55,0.2);
    }

    .form-control {
        border-radius: 0.6rem;
        border: 1px solid #ddd;
        padding: 10px 14px;
        transition: all 0.2s ease-in-out;
    }

    .form-control:focus {
        border-color: var(--primary-gold);
        box-shadow: 0 0 0 0.25rem rgba(212,175,55,0.2);
    }

    label.form-label {
        color: #333;
        font-weight: 600;
    }

    hr {
        border-top: 1px solid rgba(0,0,0,0.08);
    }

    .img-preview {
        border-radius: 0.6rem;
        box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    }

    .card-title i {
        color: var(--primary-gold);
    }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <div class="card shadow-sm border-0">
                <div class="card-header bg-premium py-3">
                    <h4 class="card-title mb-0 fw-bold d-flex align-items-center">
                        <i class="fas fa-edit me-2"></i> Edit Menu: {{ $menu->nama_menu }}
                    </h4>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('menus.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="form-label">Nama Menu</label>
                            <input type="text" name="nama_menu" class="form-control"
                                value="{{ old('nama_menu', $menu->nama_menu) }}" required>
                            @error('nama_menu') 
                                <small class="text-danger">{{ $message }}</small> 
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Harga (Rp)</label>
                            <input type="text" name="harga" class="form-control"
                                value="{{ old('harga', $menu->harga) }}" placeholder="Contoh: 10000 atau 10.000" required>
                            @error('harga') 
                                <small class="text-danger">{{ $message }}</small> 
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Foto Saat Ini</label>
                            <div class="mb-3">
                                @if($menu->foto)
                                    <img src="{{ asset('storage/'.$menu->foto) }}" width="120" class="img-thumbnail img-preview">
                                @else
                                    <span class="text-muted">Tidak ada foto terpasang.</span>
                                @endif
                            </div>

                            <label class="form-label">Upload Foto Baru (Opsional)</label>
                            <input type="file" name="foto" class="form-control">
                            @error('foto') 
                                <small class="text-danger">{{ $message }}</small> 
                            @enderror
                        </div>

                        <hr>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('menus.index') }}" class="btn btn-secondary px-4 shadow-sm">
                                <i class="fas fa-arrow-left me-1"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-premium px-4 shadow-sm">
                                <i class="fas fa-save me-1"></i> Update Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
