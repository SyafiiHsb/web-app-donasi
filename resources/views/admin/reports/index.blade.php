@extends('layouts.admin')

@section('title', 'Export Laporan')
@section('page-title', 'Export Laporan PDF')

@section('content')
<div class="row g-4">

    {{-- Export Laporan Donasi --}}
    <div class="col-md-4">
        <div class="card p-4 h-100">
            <div class="text-center mb-3">
                <i class="bi bi-file-earmark-pdf display-4 text-danger"></i>
                <h5 class="fw-bold mt-2">Laporan Donasi</h5>
                <p class="text-muted small">Export semua data transaksi donasi dengan filter tanggal.</p>
            </div>
            <form method="GET" action="{{ route('admin.reports.donations') }}">
                <div class="mb-2">
                    <label class="form-label fw-semibold small">Dari Tanggal</label>
                    <input type="date" name="start_date" class="form-control form-control-sm">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Sampai Tanggal</label>
                    <input type="date" name="end_date" class="form-control form-control-sm">
                </div>
                <button type="submit" class="btn btn-danger w-100">
                    <i class="bi bi-download me-2"></i>Download PDF
                </button>
            </form>
        </div>
    </div>

    {{-- Export Laporan Campaign --}}
    <div class="col-md-4">
        <div class="card p-4 h-100">
            <div class="text-center mb-3">
                <i class="bi bi-file-earmark-pdf display-4 text-danger"></i>
                <h5 class="fw-bold mt-2">Laporan Campaign</h5>
                <p class="text-muted small">Export semua data campaign beserta progress donasi.</p>
            </div>
            <div class="mt-auto">
                <a href="{{ route('admin.reports.campaigns') }}" class="btn btn-danger w-100">
                    <i class="bi bi-download me-2"></i>Download PDF
                </a>
            </div>
        </div>
    </div>

    {{-- Export Request Campaign --}}
    <div class="col-md-4">
        <div class="card p-4 h-100">
            <div class="text-center mb-3">
                <i class="bi bi-file-earmark-pdf display-4 text-danger"></i>
                <h5 class="fw-bold mt-2">Laporan Request Campaign</h5>
                <p class="text-muted small">Export semua data pengajuan campaign dari user.</p>
            </div>
            <div class="mt-auto">
                <a href="{{ route('admin.reports.requests') }}" class="btn btn-danger w-100">
                    <i class="bi bi-download me-2"></i>Download PDF
                </a>
            </div>
        </div>
    </div>

</div>
@endsection