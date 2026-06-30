@extends('layouts.app')

@section('title', $campaign->title)

@section('content')
<div class="container py-5">
    <div class="row g-4">
        {{-- Kolom kiri: detail campaign --}}
        <div class="col-lg-8">
            <div class="card p-4">
                {{-- Breadcrumb --}}
                <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-success">Beranda</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('campaigns.index') }}" class="text-success">Campaign</a></li>
                        <li class="breadcrumb-item active">{{ Str::limit($campaign->title, 30) }}</li>
                    </ol>
                </nav>

                {{-- Gambar --}}
                @if($campaign->image)
                    <img src="{{ Storage::url($campaign->image) }}"
                         class="img-fluid rounded mb-4"
                         style="width:100%; max-height:400px; object-fit:cover;"
                         alt="{{ $campaign->title }}">
                @endif

                {{-- Judul dan kategori --}}
                <span class="badge-kategori mb-2 d-inline-block">{{ ucfirst($campaign->category) }}</span>
                <h3 class="fw-bold">{{ $campaign->title }}</h3>

                <div class="d-flex gap-3 text-muted small mb-4">
                    <span><i class="bi bi-person me-1"></i>{{ $campaign->user->name }}</span>
                    <span><i class="bi bi-calendar me-1"></i>{{ $campaign->start_date->format('d M Y') }} — {{ $campaign->end_date->format('d M Y') }}</span>
                </div>

                <h5 class="fw-bold">Deskripsi Campaign</h5>
                <p class="text-muted" style="line-height: 1.8;">{{ $campaign->description }}</p>
            </div>

            {{-- Daftar donasi terbaru --}}
            <div class="card p-4 mt-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-people me-2"></i>Donatur Terbaru</h5>
                @if($donations->isEmpty())
                    <p class="text-muted">Jadilah yang pertama berdonasi!</p>
                @else
                    @foreach($donations as $donation)
                        <div class="d-flex align-items-center py-2 border-bottom">
                            <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                                 style="width:40px; height:40px; background:#e8f5e9; flex-shrink:0;">
                                <i class="bi bi-person-fill text-success"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold">{{ $donation->user->name }}</div>
                                @if($donation->message)
                                    <small class="text-muted fst-italic">"{{ $donation->message }}"</small>
                                @endif
                            </div>
                            <div class="text-success fw-bold">{{ $donation->formatted_amount }}</div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>

        {{-- Kolom kanan: sidebar donasi --}}
        <div class="col-lg-4">
            <div class="card p-4 sticky-top" style="top: 20px;">
                <h5 class="fw-bold mb-3">Progress Donasi</h5>

                {{-- Progress bar --}}
                <div class="mb-2">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="fw-bold text-success fs-5">{{ $campaign->formatted_collected }}</span>
                        <span class="fw-bold text-success">{{ $campaign->progress_percentage }}%</span>
                    </div>
                    <div class="progress mb-2" style="height: 12px;">
                        <div class="progress-bar"
                             style="width: {{ $campaign->progress_percentage }}%"
                             role="progressbar">
                        </div>
                    </div>
                    <small class="text-muted">dari target {{ $campaign->formatted_target }}</small>
                </div>

                <hr>

                {{-- Statistik --}}
                <div class="row text-center g-3 mb-3">
                    <div class="col-6">
                        <div class="fw-bold fs-5">{{ $campaign->donations()->where('status','verified')->count() }}</div>
                        <small class="text-muted">Donatur</small>
                    </div>
                    <div class="col-6">
                        <div class="fw-bold fs-5">{{ $campaign->remaining_days }}</div>
                        <small class="text-muted">Hari Tersisa</small>
                    </div>
                </div>

                <hr>

                {{-- Tombol donasi --}}
                @auth
                    @if($campaign->is_active)
                        <a href="{{ route('donations.create', $campaign) }}"
                           class="btn btn-hijau w-100 py-3 fw-bold fs-5">
                            <i class="bi bi-heart-fill me-2"></i>Donasi Sekarang
                        </a>
                    @else
                        <button class="btn btn-secondary w-100 py-3" disabled>
                            Campaign Sudah Berakhir
                        </button>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-hijau w-100 py-3 fw-bold">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Login untuk Donasi
                    </a>
                @endauth

                <div class="mt-3 p-3 rounded" style="background:#e8f5e9;">
                    <small class="text-success">
                        <i class="bi bi-shield-check me-1"></i>
                        Donasi Anda aman dan terpercaya. Setiap donasi diverifikasi oleh admin kami.
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection