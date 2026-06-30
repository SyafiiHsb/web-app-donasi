<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Donation;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman utama dengan statistik dan campaign terbaru
     */
    public function index()
    {
        // Ambil statistik untuk hero section
        $stats = [
            'total_campaigns'  => Campaign::where('status', 'active')->count(),
            'total_donations'  => Donation::where('status', 'verified')->count(),
            'total_collected'  => Donation::where('status', 'verified')->sum('amount'),
            'total_donors'     => Donation::where('status', 'verified')->distinct('user_id')->count('user_id'),
        ];

        // Ambil 6 campaign terbaru yang aktif untuk ditampilkan di beranda
        $campaigns = Campaign::where('status', 'active')
            ->where('end_date', '>=', now())
            ->latest()
            ->take(6)
            ->get();

        return view('home', compact('stats', 'campaigns'));
    }
}