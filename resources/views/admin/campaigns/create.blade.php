@extends('layouts.admin')

@section('title', 'Tambah Campaign')
@section('page-title', 'Tambah Campaign Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card p-4">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.campaigns.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Judul Campaign *</label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                           value="{{ old('title') }}" required>
                    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Kategori *</label>
                        <select name="category" class="form-select" required>
                            @foreach(['pendidikan','kesehatan','bencana','sosial','lingkungan','umum'] as $cat)
                                <option value="{{ $cat }}" {{ old('category')==$cat ? 'selected' : '' }}>
                                    {{ ucfirst($cat) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Target Dana (Rp) *</label>
                        <input type="number" name="target_amount"
                               class="form-control @error('target_amount') is-invalid @enderror"
                               value="{{ old('target_amount') }}" min="100000" required>
                        @error('target_amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Tanggal Mulai *</label>
                        <input type="date" name="start_date"
                               class="form-control @error('start_date') is-invalid @enderror"
                               value="{{ old('start_date') }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Tanggal Selesai *</label>
                        <input type="date" name="end_date"
                               class="form-control @error('end_date') is-invalid @enderror"
                               value="{{ old('end_date') }}" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi *</label>
                    <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                              rows="5" required>{{ old('description') }}</textarea>
                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Gambar Campaign</label>
                    <input type="file" name="image" class="form-control" accept="image/jpg,image/jpeg,image/png">
                    <small class="text-muted">Format JPG/PNG, maks 2MB</small>
                </div>

                <div class="mb-4">
                    <div class="form-check">
                        <input type="checkbox" name="is_featured" value="1"
                               class="form-check-input" id="isFeatured"
                               {{ old('is_featured') ? 'checked' : '' }}>
                        <label class="form-check-label" for="isFeatured">
                            Tampilkan sebagai campaign unggulan di beranda
                        </label>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="bi bi-check me-1"></i>Simpan Campaign
                    </button>
                    <a href="{{ route('admin.campaigns.index') }}" class="btn btn-outline-secondary px-4">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection