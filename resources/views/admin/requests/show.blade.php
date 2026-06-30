@extends('layouts.admin')

@section('title', 'Review Request')
@section('page-title', 'Review Request Campaign')

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card p-4">
            <h5 class="fw-bold mb-4">Detail Pengajuan Campaign</h5>

            @if($campaignRequest->image)
                <img src="{{ Storage::url($campaignRequest->image) }}"
                     class="img-fluid rounded mb-3"
                     style="max-height: 250px; width: 100%; object-fit: cover;"
                     alt="{{ $campaignRequest->title }}">
            @endif

            <table class="table table-borderless">
                <tr>
                    <td class="text-muted fw-semibold" width="35%">Judul</td>
                    <td class="fw-bold">{{ $campaignRequest->title }}</td>
                </tr>
                <tr>
                    <td class="text-muted fw-semibold">Pengaju</td>
                    <td>{{ $campaignRequest->user->name }} <small class="text-muted">({{ $campaignRequest->user->email }})</small></td>
                </tr>
                <tr>
                    <td class="text-muted fw-semibold">Kategori</td>
                    <td>{{ ucfirst($campaignRequest->category) }}</td>
                </tr>
                <tr>
                    <td class="text-muted fw-semibold">Target Dana</td>
                    <td class="text-success fw-bold">Rp {{ number_format($campaignRequest->target_amount, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="text-muted fw-semibold">Periode</td>
                    <td>{{ $campaignRequest->start_date->format('d M Y') }} — {{ $campaignRequest->end_date->format('d M Y') }}</td>
                </tr>
                <tr>
                    <td class="text-muted fw-semibold">Deskripsi</td>
                    <td>{{ $campaignRequest->description }}</td>
                </tr>
                <tr>
                    <td class="text-muted fw-semibold">Alasan</td>
                    <td class="fst-italic">{{ $campaignRequest->reason }}</td>
                </tr>
                <tr>
                    <td class="text-muted fw-semibold">Diajukan</td>
                    <td>{{ $campaignRequest->created_at->format('d M Y, H:i') }}</td>
                </tr>
            </table>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card p-4">
            <h5 class="fw-bold mb-4">
                <i class="bi bi-clipboard-check me-2 text-success"></i>Keputusan Admin
            </h5>

            @if($campaignRequest->status === 'pending')
                <div class="alert alert-info mb-3">
                    <i class="bi bi-info-circle me-2"></i>
                    Jika <strong>Disetujui</strong>, campaign akan otomatis dibuat dan langsung aktif di website.
                </div>

                <form method="POST" action="{{ route('admin.requests.process', $campaignRequest) }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Keputusan *</label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="action"
                                       value="approved" id="approveBtn" required>
                                <label class="form-check-label text-success fw-bold" for="approveBtn">
                                    <i class="bi bi-check-circle"></i> Setujui
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="action"
                                       value="rejected" id="rejectBtn">
                                <label class="form-check-label text-danger fw-bold" for="rejectBtn">
                                    <i class="bi bi-x-circle"></i> Tolak
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Catatan untuk User</label>
                        <textarea name="admin_note" class="form-control" rows="4"
                                  placeholder="Tuliskan alasan persetujuan atau penolakan..."></textarea>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success fw-bold">
                            <i class="bi bi-save me-2"></i>Kirim Keputusan
                        </button>
                        <a href="{{ route('admin.requests.index') }}" class="btn btn-outline-secondary">
                            Kembali
                        </a>
                    </div>
                </form>
            @else
                <div class="alert {{ $campaignRequest->status === 'approved' ? 'alert-success' : 'alert-danger' }}">
                    <i class="bi bi-{{ $campaignRequest->status === 'approved' ? 'check-circle' : 'x-circle' }} me-2"></i>
                    Request telah <strong>{{ $campaignRequest->status === 'approved' ? 'disetujui' : 'ditolak' }}</strong>.
                </div>

                @if($campaignRequest->admin_note)
                    <div class="mb-3">
                        <strong>Catatan Admin:</strong>
                        <p class="text-muted mt-1">{{ $campaignRequest->admin_note }}</p>
                    </div>
                @endif

                @if($campaignRequest->status === 'approved' && $campaignRequest->campaign)
                    <a href="{{ route('admin.campaigns.index') }}" class="btn btn-success btn-sm mb-2">
                        <i class="bi bi-megaphone me-1"></i>Lihat Campaign
                    </a>
                @endif

                <br>
                <a href="{{ route('admin.requests.index') }}" class="btn btn-outline-secondary mt-2">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            @endif
        </div>
    </div>
</div>
@endsection