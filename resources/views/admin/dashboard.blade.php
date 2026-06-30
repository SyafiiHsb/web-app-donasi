@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')

@section('content')
{{-- Kartu Statistik --}}
<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="stat-card" style="background: linear-gradient(135deg, #1a6b3c, #28a745);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="fs-1 fw-bold">{{ $stats['total_campaigns'] }}</div>
                    <div class="opacity-75">Total Campaign</div>
                </div>
                <i class="bi bi-megaphone opacity-50" style="font-size: 2.5rem;"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card" style="background: linear-gradient(135deg, #17a2b8, #20c997);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="fs-1 fw-bold">{{ $stats['total_users'] }}</div>
                    <div class="opacity-75">Total User</div>
                </div>
                <i class="bi bi-people opacity-50" style="font-size: 2.5rem;"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card" style="background: linear-gradient(135deg, #fd7e14, #ffc107);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="fs-1 fw-bold">{{ $stats['pending_donations'] }}</div>
                    <div class="opacity-75">Donasi Pending</div>
                </div>
                <i class="bi bi-hourglass opacity-50" style="font-size: 2.5rem;"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card" style="background: linear-gradient(135deg, #6f42c1, #e83e8c);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="fs-1 fw-bold">{{ $stats['pending_requests'] }}</div>
                    <div class="opacity-75">Request Pending</div>
                </div>
                <i class="bi bi-inbox opacity-50" style="font-size: 2.5rem;"></i>
            </div>
        </div>
    </div>
</div>

{{-- Total Dana Terkumpul --}}
<div class="card p-4 mb-4" style="background: linear-gradient(135deg, #1a6b3c, #28a745); color: white;">
    <div class="row align-items-center">
        <div class="col">
            <h6 class="opacity-75">Total Dana Terkumpul (Terverifikasi)</h6>
            <h2 class="fw-bold mb-0">
                Rp {{ number_format($stats['total_collected'], 0, ',', '.') }}
            </h2>
        </div>
        <div class="col-auto">
            <i class="bi bi-bank" style="font-size: 3rem; opacity: 0.4;"></i>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Donasi Menunggu Verifikasi --}}
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-cash-stack me-2 text-warning"></i>Donasi Pending</h5>
                <a href="{{ route('admin.donations.index') }}" class="btn btn-sm btn-outline-warning">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                @if($recentDonations->isEmpty())
                    <div class="text-center py-4 text-muted">Tidak ada donasi pending.</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Donatur</th>
                                    <th>Campaign</th>
                                    <th>Jumlah</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentDonations as $donation)
                                    <tr>
                                        <td><small>{{ $donation->user->name }}</small></td>
                                        <td><small>{{ Str::limit($donation->campaign->title, 20) }}</small></td>
                                        <td class="text-success fw-bold"><small>{{ $donation->formatted_amount }}</small></td>
                                        <td>
                                            <a href="{{ route('admin.donations.show', $donation) }}"
                                               class="btn btn-xs btn-outline-primary btn-sm">
                                                Review
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Request Campaign Pending --}}
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-inbox me-2 text-info"></i>Request Pending</h5>
                <a href="{{ route('admin.requests.index') }}" class="btn btn-sm btn-outline-info">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                @if($recentRequests->isEmpty())
                    <div class="text-center py-4 text-muted">Tidak ada request pending.</div>
                @else
                    @foreach($recentRequests as $req)
                        <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold small">{{ Str::limit($req->title, 30) }}</div>
                                <small class="text-muted">
                                    <i class="bi bi-person me-1"></i>{{ $req->user->name }}
                                    · {{ $req->created_at->diffForHumans() }}
                                </small>
                            </div>
                            <a href="{{ route('admin.requests.show', $req) }}"
                               class="btn btn-sm btn-outline-success">
                                Review
                            </a>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</div>
@endsection