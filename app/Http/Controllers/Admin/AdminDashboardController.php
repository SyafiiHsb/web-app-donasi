<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\CampaignRequest;
use App\Models\Donation;
use App\Models\User;

class AdminDashboardController extends Controller
{
    /**
     * Tampilkan dashboard admin dengan semua statistik
     */
    public function index()
    {
        $stats = [
            // Statistik utama
            'total_users'         => User::where('role', 'user')->count(),
            'total_campaigns'     => Campaign::count(),
            'active_campaigns'    => Campaign::where('status', 'active')->count(),
            'total_donations'     => Donation::count(),
            'pending_donations'   => Donation::where('status', 'pending')->count(),
            'verified_donations'  => Donation::where('status', 'verified')->count(),
            'total_collected'     => Donation::where('status', 'verified')->sum('amount'),
            'pending_requests'    => CampaignRequest::where('status', 'pending')->count(),
        ];

        // 5 donasi terbaru yang menunggu verifikasi
        $recentDonations = Donation::with(['user', 'campaign'])
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        // 5 request campaign terbaru
        $recentRequests = CampaignRequest::with('user')
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentDonations', 'recentRequests'));
    }
}