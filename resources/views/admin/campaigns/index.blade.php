@extends('layouts.admin')

@section('title', 'Kelola Campaign')
@section('page-title', 'Kelola Campaign')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Daftar Campaign</h5>
    <a href="{{ route('admin.campaigns.create') }}" class="btn btn-success">
        <i class="bi bi-plus me-1"></i>Tambah Campaign
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Judul</th>
                        <th>Target</th>
                        <th>Terkumpul</th>
                        <th>Progress</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($campaigns as $campaign)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="fw-semibold">{{ Str::limit($campaign->title, 40) }}</div>
                                <small class="text-muted">
                                    <i class="bi bi-person me-1"></i>{{ $campaign->user->name }}
                                    · {{ ucfirst($campaign->category) }}
                                </small>
                            </td>
                            <td>{{ $campaign->formatted_target }}</td>
                            <td class="text-success fw-bold">{{ $campaign->formatted_collected }}</td>
                            <td style="min-width: 100px;">
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar" style="width:{{ $campaign->progress_percentage }}%"></div>
                                </div>
                                <small class="text-muted">{{ $campaign->progress_percentage }}%</small>
                            </td>
                            <td>
                                @if($campaign->status === 'active')
                                    <span class="badge bg-success">Aktif</span>
                                @elseif($campaign->status === 'completed')
                                    <span class="badge bg-info">Selesai</span>
                                @else
                                    <span class="badge bg-secondary">Dibatalkan</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.campaigns.edit', $campaign) }}"
                                       class="btn btn-sm btn-outline-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.campaigns.destroy', $campaign) }}"
                                          onsubmit="return confirm('Hapus campaign ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                Belum ada campaign.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">
            {{ $campaigns->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection