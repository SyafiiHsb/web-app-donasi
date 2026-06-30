@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

{{-- ===================== HERO SECTION ===================== --}}
<section style="background: linear-gradient(135deg, #1a6b3c 0%, #28a745 100%); color: white; padding: 80px 0;">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-3">
            <i class="bi bi-heart-fill me-3"></i>Bersama Kita Peduli
        </h1>
        <p class="lead mb-4" style="max-width: 600px; margin: 0 auto;">
            Platform donasi terpercaya untuk membantu sesama. Setiap kontribusi, sekecil apapun, berarti besar bagi yang membutuhkan.
        </p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="{{ route('campaigns.index') }}" class="btn btn-light btn-lg fw-bold px-4">
                <i class="bi bi-search me-2"></i>Lihat Campaign
            </a>
            @auth
                <a href="{{ route('campaign-requests.create') }}" class="btn btn-outline-light btn-lg px-4">
                    <i class="bi bi-plus-circle me-2"></i>Ajukan Campaign
                </a>
            @else
                <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg px-4">
                    <i class="bi bi-person-plus me-2"></i>Mulai Berdonasi
                </a>
            @endauth
        </div>
    </div>
</section>

{{-- ===================== STATISTIK ===================== --}}
<section class="py-5" style="background: white;">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-3 col-6">
                <div class="p-3">
                    <div class="display-5 fw-bold text-success">{{ $stats['total_campaigns'] }}</div>
                    <div class="text-muted mt-1">Campaign Aktif</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-3">
                    <div class="display-5 fw-bold text-success">{{ $stats['total_donors'] }}</div>
                    <div class="text-muted mt-1">Donatur</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-3">
                    <div class="display-5 fw-bold text-success">{{ $stats['total_donations'] }}</div>
                    <div class="text-muted mt-1">Total Donasi</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-3">
                    <div class="display-5 fw-bold text-success">
                        Rp {{ number_format($stats['total_collected'] / 1000000, 1) }}Jt
                    </div>
                    <div class="text-muted mt-1">Dana Terkumpul</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===================== CAMPAIGN TERBARU ===================== --}}
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">Campaign Terbaru</h2>
                <p class="text-muted mb-0">Bantu mereka yang membutuhkan</p>
            </div>
            <a href="{{ route('campaigns.index') }}" class="btn btn-outline-success">
                Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        @if($campaigns->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-inbox display-4 text-muted"></i>
                <p class="text-muted mt-3">Belum ada campaign aktif saat ini.</p>
            </div>
        @else
            <div class="row g-4">
                @foreach($campaigns as $campaign)
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100">
                            {{-- Gambar campaign --}}
                            @if($campaign->image)
                                <img src="{{ Storage::url($campaign->image) }}"
                                     class="card-img-top"
                                     style="height: 200px; object-fit: cover; border-radius: 12px 12px 0 0;"
                                     alt="{{ $campaign->title }}">
                            @else
                                <div class="d-flex align-items-center justify-content-center"
                                     style="height:200px; background: linear-gradient(135deg, #e8f5e9, #c8e6c9); border-radius: 12px 12px 0 0;">
                                    <i class="bi bi-heart display-4 text-success"></i>
                                </div>
                            @endif

                            <div class="card-body d-flex flex-column">
                                {{-- Kategori --}}
                                <div class="mb-2">
                                    <span class="badge-kategori">{{ ucfirst($campaign->category) }}</span>
                                    @if($campaign->is_featured)
                                        <span class="badge bg-warning text-dark ms-1">
                                            <i class="bi bi-star-fill me-1"></i>Unggulan
                                        </span>
                                    @endif
                                </div>

                                {{-- Judul --}}
                                <h5 class="card-title fw-bold">{{ Str::limit($campaign->title, 55) }}</h5>

                                {{-- Deskripsi singkat --}}
                                <p class="card-text text-muted small flex-grow-1">
                                    {{ Str::limit($campaign->description, 100) }}
                                </p>

                                {{-- Progress bar --}}
                                <div class="mt-auto">
                                    <div class="d-flex justify-content-between mb-1">
                                        <small class="text-success fw-bold">{{ $campaign->formatted_collected }}</small>
                                        <small class="text-muted">{{ $campaign->progress_percentage }}%</small>
                                    </div>
                                    <div class="progress mb-2" style="height: 8px;">
                                        <div class="progress-bar"
                                             style="width: {{ $campaign->progress_percentage }}%"
                                             role="progressbar">
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <small class="text-muted">Target: {{ $campaign->formatted_target }}</small>
                                        <small class="text-muted">
                                            <i class="bi bi-clock me-1"></i>{{ $campaign->remaining_days }} hari lagi
                                        </small>
                                    </div>

                                    <a href="{{ route('campaigns.show', $campaign) }}"
                                       class="btn btn-hijau w-100 mt-3 fw-semibold">
                                        <i class="bi bi-heart me-2"></i>Donasi Sekarang
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- ===================== CALL TO ACTION ===================== --}}
<section class="py-5" style="background: linear-gradient(135deg, #1a6b3c 0%, #28a745 100%); color: white;">
    <div class="container text-center">
        <h3 class="fw-bold mb-3">Punya Campaign untuk Diajukan?</h3>
        <p class="mb-4 opacity-75">Ajukan campaign Anda dan dapatkan dukungan dari ribuan donatur.</p>
        @auth
            <a href="{{ route('campaign-requests.create') }}" class="btn btn-light btn-lg fw-bold px-5">
                <i class="bi bi-plus-circle me-2"></i>Ajukan Campaign Sekarang
            </a>
        @else
            <a href="{{ route('register') }}" class="btn btn-light btn-lg fw-bold px-5">
                <i class="bi bi-person-plus me-2"></i>Daftar & Ajukan Campaign
            </a>
        @endauth
    </div>
</section>

@endsection