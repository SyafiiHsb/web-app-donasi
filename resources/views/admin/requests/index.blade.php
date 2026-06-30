@extends('layouts.admin')

@section('title', 'Request Campaign')
@section('page-title', 'Kelola Request Campaign')

@section('content')
<div class="card mb-3 p-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status')=='pending' ? 'selected' : '' }}>Pending</option>
                <option value="approved" {{ request('status')=='approved' ? 'selected' : '' }}>Disetujui</option>
                <option value="rejected" {{ request('status')=='rejected' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-success btn-sm">Filter</button>
            <a href="{{ route('admin.requests.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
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
                        <th>Judul Campaign</th>
                        <th>Pengaju</th>
                        <th>Target</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($requests as $req)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><small class="fw-semibold">{{ Str::limit($req->title, 35) }}</small></td>
                            <td><small>{{ $req->user->name }}</small></td>
                            <td><small>Rp {{ number_format($req->target_amount, 0, ',', '.') }}</small></td>
                            <td><span class="badge bg-light text-dark">{{ ucfirst($req->category) }}</span></td>
                            <td><small>{{ $req->created_at->format('d M Y') }}</small></td>
                            <td>{!! $req->status_badge !!}</td>
                            <td>
                                <a href="{{ route('admin.requests.show', $req) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> Review
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center py-4 text-muted">Tidak ada request.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $requests->links('pagination::bootstrap-5') }}</div>
    </div>
</div>
@endsection