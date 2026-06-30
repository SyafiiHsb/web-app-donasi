<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\CampaignRequest;
use App\Models\Donation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Tampilkan halaman laporan dengan form filter
     */
    public function index()
    {
        return view('admin.reports.index');
    }

    /**
     * Export laporan donasi ke PDF
     */
    public function exportDonations(Request $request)
    {
        $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date'   => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $query = Donation::with(['user', 'campaign']);

        // Filter berdasarkan tanggal jika diisi
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $donations    = $query->latest()->get();
        $totalAmount  = $donations->where('status', 'verified')->sum('amount');
        $startDate    = $request->start_date ?? 'Semua';
        $endDate      = $request->end_date ?? 'Semua';

        // Render PDF dari view blade
        $pdf = Pdf::loadView('admin.reports.donations-pdf', compact(
            'donations', 'totalAmount', 'startDate', 'endDate'
        ))->setPaper('a4', 'landscape');

        // Download PDF dengan nama file dinamis
        return $pdf->download('laporan-donasi-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Export laporan campaign ke PDF
     */
    public function exportCampaigns(Request $request)
    {
        $campaigns   = Campaign::with('user')->latest()->get();
        $totalTarget = $campaigns->sum('target_amount');
        $totalRaised = $campaigns->sum('collected_amount');

        $pdf = Pdf::loadView('admin.reports.campaigns-pdf', compact(
            'campaigns', 'totalTarget', 'totalRaised'
        ))->setPaper('a4', 'landscape');

        return $pdf->download('laporan-campaign-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Export laporan request campaign ke PDF
     */
    public function exportRequests(Request $request)
    {
        $requests = CampaignRequest::with('user')->latest()->get();

        $pdf = Pdf::loadView('admin.reports.requests-pdf', compact('requests'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-request-' . now()->format('Y-m-d') . '.pdf');
    }
}