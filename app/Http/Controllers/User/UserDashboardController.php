<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Dashboard user: riwayat donasi dan status request campaign
     */
    public function index()
    {
        $user = Auth::user();

        // Riwayat donasi user dengan pagination
        $donations = $user->donations()
            ->with('campaign')
            ->latest()
            ->paginate(10);

        // Semua request campaign user
        $campaignRequests = $user->campaignRequests()
            ->latest()
            ->get();

        // Statistik ringkas user
        $stats = [
            'total_donated'    => $user->donations()->where('status', 'verified')->sum('amount'),
            'total_donations'  => $user->donations()->count(),
            'verified_count'   => $user->donations()->where('status', 'verified')->count(),
            'pending_count'    => $user->donations()->where('status', 'pending')->count(),
            'total_requests'   => $user->campaignRequests()->count(),
            'approved_requests'=> $user->campaignRequests()->where('status', 'approved')->count(),
        ];

        return view('user.dashboard', compact('donations', 'campaignRequests', 'stats'));
    }
}