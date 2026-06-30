@extends('layouts.app')

@section('title', 'Daftar Campaign')

@section('content')
<div class="container py-5">
    <div class="row">
        {{-- Sidebar Filter --}}
        <div class="col-md-3 mb-4">
            <div class="card p-3">
                <h5 class="fw-bold mb-3"><i class="bi bi-funnel me-2"></i>Filter</h5>
                <form method="GET" action="{{ route('campaigns.index') }}">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Cari Campaign</label>
                        <input type="text" name="search" class="form-control"
                               value="{{ request('search') }}" placeholder="Kata kunci...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kategori</label>
                        <select name="category" class="form-select">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>
                                    {{ ucfirst($cat) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-hijau w-100">
                        <i class="bi bi-search me-2"></i>Cari
                    </button>
                    <a href="{{ route('campaigns.index') }}" class="btn btn-outline-secondary w-100 mt-2">
                        Reset
                    </a>
                </form>
            </div>
        </div>

        {{-- Daftar Campaign --}}
        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold mb-0">
                    Semua Campaign
                    <span class="badge bg-success ms-2">{{ $campaigns->total() }}</span>
                </h4>
            </div>

            @if($campaigns->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-inbox display-3 text-muted"></i>
                    <h5 class="mt-3 text-muted">Tidak ada campaign ditemukan</h5>
                    <a href="{{ route('campaigns.index') }}" class="btn btn-outline-success mt-2">Reset Filter</a>
                </div>
            @else
                <div class="row g-4">
                    @foreach($campaigns as $campaign)
                        <div class="col-md-6 col-xl-4">
                            <div class="card h-100">
                                @if($campaign->image)
                                    <img src="{{ Storage::url($campaign->image) }}"
                                         class="card-img-top"
                                         style="height:180px; object-fit:cover; border-radius: 12px 12px 0 0;"
                                         alt="{{ $campaign->title }}">
                                @else
                                    <div class="d-flex align-items-center justify-content-center"
                                         style="height:180px; background: linear-gradient(135deg,#e8f5e9,#c8e6c9); border-radius:12px 12px 0 0;">
                                        <i class="bi bi-heart display-4 text-success"></i>
                                    </div>
                                @endif
                                <div class="card-body d-flex flex-column">
                                    <span class="badge-kategori mb-2 d-inline-block">{{ ucfirst($campaign->category) }}</span>
                                    <h6 class="fw-bold">{{ Str::limit($campaign->title, 50) }}</h6>
                                    <p class="text-muted small flex-grow-1">{{ Str::limit($campaign->description, 80) }}</p>
                                    <div class="mt-auto">
                                        <div class="d-flex justify-content-between mb-1">
                                            <small class="text-success fw-bold">{{ $campaign->formatted_collected }}</small>
                                            <small class="text-muted">{{ $campaign->progress_percentage }}%</small>
                                        </div>
                                        <div class="progress mb-2" style="height:7px;">
                                            <div class="progress-bar" style="width:{{ $campaign->progress_percentage }}%"></div>
                                        </div>
                                        <div class="d-flex justify-content-between mb-3">
                                            <small class="text-muted">Target: {{ $campaign->formatted_target }}</small>
                                            <small class="text-muted">{{ $campaign->remaining_days }} hari</small>
                                        </div>
                                        <a href="{{ route('campaigns.show', $campaign) }}" class="btn btn-hijau w-100 btn-sm fw-semibold">
                                            <i class="bi bi-heart me-1"></i>Donasi
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="mt-4 d-flex justify-content-center">
                    {{ $campaigns->withQueryString()->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection