@extends('layouts.admin')

@section('title', 'Kelola Donasi')
@section('page-title', 'Kelola Donasi')

@section('content')
<div class="card mb-3 p-3">
    <form method="GET" action="{{ route('admin.donations.index') }}" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label mb-1 fw-semibold">Filter Status</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status')=='pending' ? 'selected' : '' }}>Pending</option>
                <option value="verified" {{ request('status')=='verified' ? 'selected' : '' }}>Terverifikasi</option>
                <option value="rejected" {{ request('status')=='rejected' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-success btn-sm">Filter</button>
            <a href="{{ route('admin.donations.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Donatur</th>
                        <th>Campaign</th>
                        <th>Jumlah</th>
                        <th>Metode</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($donations as $donation)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><small class="fw-semibold">{{ $donation->user->name }}</small></td>
                            <td><small>{{ Str::limit($donation->campaign->title, 25) }}</small></td>
                            <td class="text-success fw-bold"><small>{{ $donation->formatted_amount }}</small></td>
                            <td><small>{{ str_replace('_', ' ', ucfirst($donation->payment_method)) }}</small></td>
                            <td><small>{{ $donation->created_at->format('d M Y H:i') }}</small></td>
                            <td>{!! $donation->status_badge !!}</td>
                            <td>
                                <a href="{{ route('admin.donations.show', $donation) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center py-4 text-muted">Tidak ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $donations->links('pagination::bootstrap-5') }}</div>
    </div>
</div>
@endsection