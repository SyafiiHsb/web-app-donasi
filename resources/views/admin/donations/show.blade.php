@extends('layouts.admin')

@section('title', 'Detail Donasi')
@section('page-title', 'Verifikasi Donasi')

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card p-4">
            <h5 class="fw-bold mb-4"><i class="bi bi-info-circle me-2 text-success"></i>Detail Donasi</h5>

            <table class="table table-borderless">
                <tr>
                    <td class="text-muted fw-semibold" width="40%">Donatur</td>
                    <td>{{ $donation->user->name }}</td>
                </tr>
                <tr>
                    <td class="text-muted fw-semibold">Email</td>
                    <td>{{ $donation->user->email }}</td>
                </tr>
                <tr>
                    <td class="text-muted fw-semibold">Campaign</td>
                    <td>{{ $donation->campaign->title }}</td>
                </tr>
                <tr>
                    <td class="text-muted fw-semibold">Jumlah Donasi</td>
                    <td class="text-success fw-bold fs-5">{{ $donation->formatted_amount }}</td>
                </tr>
                <tr>
                    <td class="text-muted fw-semibold">Metode Bayar</td>
                    <td>{{ str_replace('_', ' ', ucfirst($donation->payment_method)) }}</td>
                </tr>
                <tr>
                    <td class="text-muted fw-semibold">Pesan</td>
                    <td>{{ $donation->message ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="text-muted fw-semibold">Status</td>
                    <td>{!! $donation->status_badge !!}</td>
                </tr>
                <tr>
                    <td class="text-muted fw-semibold">Tanggal</td>
                    <td>{{ $donation->created_at->format('d M Y, H:i') }}</td>
                </tr>
            </table>

            {{-- Bukti transfer --}}
            @if($donation->payment_proof)
                <h6 class="fw-bold mt-3">Bukti Transfer:</h6>
                <img src="{{ Storage::url($donation->payment_proof) }}"
                     class="img-fluid rounded border"
                     style="max-height: 300px; cursor: pointer;"
                     onclick="window.open(this.src)"
                     alt="Bukti Transfer"
                     title="Klik untuk perbesar">
                <small class="text-muted d-block mt-1">Klik gambar untuk memperbesar</small>
            @endif
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card p-4">
            <h5 class="fw-bold mb-4"><i class="bi bi-check-circle me-2 text-success"></i>Verifikasi Donasi</h5>

            @if($donation->status === 'pending')
                <form method="POST" action="{{ route('admin.donations.verify', $donation) }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Keputusan *</label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status" value="verified" id="approved" required>
                                <label class="form-check-label text-success fw-semibold" for="approved">
                                    <i class="bi bi-check-circle"></i> Setujui
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status" value="rejected" id="rejected">
                                <label class="form-check-label text-danger fw-semibold" for="rejected">
                                    <i class="bi bi-x-circle"></i> Tolak
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Catatan Admin</label>
                        <textarea name="admin_note" class="form-control" rows="3"
                                  placeholder="Catatan untuk donatur (opsional)..."></textarea>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success fw-bold">
                            <i class="bi bi-save me-2"></i>Simpan Verifikasi
                        </button>
                        <a href="{{ route('admin.donations.index') }}" class="btn btn-outline-secondary">
                            Kembali
                        </a>
                    </div>
                </form>
            @else
                <div class="alert {{ $donation->status === 'verified' ? 'alert-success' : 'alert-danger' }}">
                    <i class="bi bi-{{ $donation->status === 'verified' ? 'check-circle' : 'x-circle' }} me-2"></i>
                    Donasi sudah <strong>{{ $donation->status === 'verified' ? 'diverifikasi' : 'ditolak' }}</strong>.
                </div>
                @if($donation->admin_note)
                    <div class="mt-2">
                        <strong>Catatan Admin:</strong>
                        <p class="text-muted">{{ $donation->admin_note }}</p>
                    </div>
                @endif
                <a href="{{ route('admin.donations.index') }}" class="btn btn-outline-secondary mt-2">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            @endif
        </div>
    </div>
</div>
@endsection