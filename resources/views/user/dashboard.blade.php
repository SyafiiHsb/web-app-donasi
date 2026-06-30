@extends('layouts.app')

@section('title', 'Dashboard Saya')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col">
            <h4 class="fw-bold">
                <i class="bi bi-person-circle me-2 text-success"></i>
                Selamat datang, {{ Auth::user()->name }}!
            </h4>
            <p class="text-muted">Kelola donasi dan campaign Anda di sini.</p>
        </div>
        <div class="col-auto">
            <a href="{{ route('campaign-requests.create') }}" class="btn btn-hijau">
                <i class="bi bi-plus me-1"></i>Ajukan Campaign
            </a>
        </div>
    </div>

    {{-- Statistik User --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card p-3 text-center" style="border-left: 4px solid #28a745;">
                <div class="fs-4 fw-bold text-success">
                    Rp {{ number_format($stats['total_donated'], 0, ',', '.') }}
                </div>
                <small class="text-muted">Total Donasi Terverifikasi</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 text-center" style="border-left: 4px solid #17a2b8;">
                <div class="fs-4 fw-bold text-info">{{ $stats['total_donations'] }}</div>
                <small class="text-muted">Total Transaksi Donasi</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 text-center" style="border-left: 4px solid #ffc107;">
                <div class="fs-4 fw-bold text-warning">{{ $stats['pending_count'] }}</div>
                <small class="text-muted">Menunggu Verifikasi</small>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Riwayat Donasi --}}
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0"><i class="bi bi-clock-history me-2 text-success"></i>Riwayat Donasi</h5>
                </div>
                <div class="card-body p-0">
                    @if($donations->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-heart display-4"></i>
                            <p class="mt-2">Belum ada donasi. <a href="{{ route('campaigns.index') }}" class="text-success">Mulai donasi sekarang!</a></p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Campaign</th>
                                        <th>Jumlah</th>
                                        <th>Tanggal</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($donations as $donation)
                                        <tr>
                                            <td>
                                                <small class="fw-semibold">
                                                    {{ Str::limit($donation->campaign->title, 30) }}
                                                </small>
                                            </td>
                                            <td class="text-success fw-bold">{{ $donation->formatted_amount }}</td>
                                            <td><small>{{ $donation->created_at->format('d M Y') }}</small></td>
                                            <td>{!! $donation->status_badge !!}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="px-3 py-2">
                            {{ $donations->links('pagination::bootstrap-5') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Status Request Campaign --}}
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0"><i class="bi bi-megaphone me-2 text-success"></i>Request Campaign</h5>
                </div>
                <div class="card-body p-0">
                    @if($campaignRequests->isEmpty())
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-megaphone display-5"></i>
                            <p class="mt-2 small">Belum ada pengajuan campaign.</p>
                            <a href="{{ route('campaign-requests.create') }}" class="btn btn-sm btn-outline-success">
                                + Ajukan Sekarang
                            </a>
                        </div>
                    @else
                        @foreach($campaignRequests as $req)
                            <div class="p-3 border-bottom">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="fw-semibold small">{{ Str::limit($req->title, 35) }}</div>
                                        <small class="text-muted">{{ $req->created_at->format('d M Y') }}</small>
                                    </div>
                                    {!! $req->status_badge !!}
                                </div>
                                @if($req->admin_note)
                                    <div class="mt-2 p-2 rounded" style="background:#f8f9fa;">
                                        <small class="text-muted">
                                            <i class="bi bi-chat-left-text me-1"></i>
                                            <strong>Catatan Admin:</strong> {{ $req->admin_note }}
                                        </small>
                                    </div>
                                @endif
                                @if($req->status === 'approved' && $req->campaign)
                                    <div class="mt-2">
                                        <a href="{{ route('campaigns.show', $req->campaign) }}"
                                           class="btn btn-sm btn-success">
                                            <i class="bi bi-eye me-1"></i>Lihat Campaign
                                        </a>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection