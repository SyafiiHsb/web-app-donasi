@extends('layouts.admin')

@section('title', 'Edit Campaign')
@section('page-title', 'Edit Campaign')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card p-4">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.campaigns.update', $campaign) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Judul Campaign *</label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                           value="{{ old('title', $campaign->title) }}" required>
                    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Kategori *</label>
                        <select name="category" class="form-select @error('category') is-invalid @enderror" required>
                            @foreach(['pendidikan','kesehatan','bencana','sosial','lingkungan','umum'] as $cat)
                                <option value="{{ $cat }}" {{ old('category', $campaign->category) === $cat ? 'selected' : '' }}>
                                    {{ ucfirst($cat) }}
                                </option>
                            @endforeach
                        </select>
                        @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Target Dana (Rp) *</label>
                        <input type="number" name="target_amount"
                               class="form-control @error('target_amount') is-invalid @enderror"
                               value="{{ old('target_amount', $campaign->target_amount) }}" min="100000" required>
                        @error('target_amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Tanggal Mulai *</label>
                        <input type="date" name="start_date"
                               class="form-control @error('start_date') is-invalid @enderror"
                               value="{{ old('start_date', $campaign->start_date?->format('Y-m-d')) }}" required>
                        @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Tanggal Selesai *</label>
                        <input type="date" name="end_date"
                               class="form-control @error('end_date') is-invalid @enderror"
                               value="{{ old('end_date', $campaign->end_date?->format('Y-m-d')) }}" required>
                        @error('end_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi *</label>
                    <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                              rows="6" required>{{ old('description', $campaign->description) }}</textarea>
                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Status Campaign *</label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                            @foreach(['active' => 'Aktif', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $value => $label)
                                <option value="{{ $value }}" {{ old('status', $campaign->status) === $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Tampilkan sebagai unggulan</label>
                        <div class="form-check mt-2">
                            <input type="checkbox" name="is_featured" value="1"
                                   class="form-check-input" id="isFeatured"
                                   {{ old('is_featured', $campaign->is_featured) ? 'checked' : '' }}>
                            <label class="form-check-label" for="isFeatured">
                                Ya, jadikan campaign unggulan
                            </label>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Gambar Campaign</label>
                    @if ($campaign->image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $campaign->image) }}" alt="Gambar campaign" class="img-fluid rounded" style="max-height: 220px;">
                        </div>
                    @endif
                    <input type="file" name="image" class="form-control" accept="image/jpg,image/jpeg,image/png">
                    <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar. Format JPG/PNG, maks 2MB.</small>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="bi bi-pencil-square me-1"></i>Perbarui Campaign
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
