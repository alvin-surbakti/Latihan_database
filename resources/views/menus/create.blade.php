@extends('layouts.app') 
 
@section('content') 
<style>
    .bg-premium {
        background: linear-gradient(90deg, #1a1a1a, #2b2b2b);
    }

    .btn-gold {
        background-color: #d4af37;
        border: none;
        color: #1a1a1a;
        font-weight: 600;
        transition: all 0.2s ease-in-out;
    }

    .btn-gold:hover {
        background-color: #c19b2e;
        transform: translateY(-1px);
        color: #fff;
    }

    .card {
        border-radius: 1rem;
        overflow: hidden;
        border: none;
    }

    .card-header {
        background: #1f1f1f;
        border-bottom: 3px solid #d4af37;
    }

    .card-header h4 {
        color: #f8f9fa;
    }

    .form-control {
        border-radius: 0.6rem;
        border: 1px solid #ccc;
        padding: 10px 14px;
        transition: all 0.2s ease-in-out;
    }

    .form-control:focus {
        border-color: #d4af37;
        box-shadow: 0 0 0 0.2rem rgba(212,175,55,0.2);
    }

    label.form-label {
        color: #212529;
        font-weight: 600;
    }

    .btn-secondary {
        background-color: #343a40;
        border: none;
        color: #fff;
        font-weight: 600;
    }

    .btn-secondary:hover {
        background-color: #222;
        color: #fff;
    }

    .card:hover {
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        transition: all 0.3s ease-in-out;
    }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <div class="card shadow-sm border-0">
                <div class="card-header py-3 bg-premium">
                    <h4 class="card-title mb-0 fw-bold d-flex align-items-center">
                        <i class="fas fa-plus-circle me-2 text-gold"></i> 
                        <span style="color:#d4af37;">Tambah Menu Baru</span>
                    </h4>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('menus.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label">Nama Menu</label>
                            <input type="text" name="nama_menu" class="form-control" value="{{ old('nama_menu') }}" required>
                            @error('nama_menu') 
                                <small class="text-danger">{{ $message }}</small> 
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Harga (Rp)</label>
                            <input type="text" name="harga" class="form-control" value="{{ old('harga') }}" placeholder="Contoh: 10000 atau 10.000" required>
                            @error('harga') 
                                <small class="text-danger">{{ $message }}</small> 
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Foto Menu</label>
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
                            <button type="submit" class="btn btn-gold px-4 shadow-sm">
                                <i class="fas fa-save me-1"></i> Simpan Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
