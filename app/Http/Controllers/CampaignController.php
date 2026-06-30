<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    /**
     * Tampilkan daftar semua campaign aktif dengan pagination
     */
    public function index(Request $request)
    {
        // Query dasar: hanya campaign aktif
        $query = Campaign::where('status', 'active')
            ->where('end_date', '>=', now());

        // Filter berdasarkan kategori jika dipilih
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Pencarian berdasarkan judul
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // Ambil data dengan pagination 9 item per halaman
        $campaigns = $query->latest()->paginate(9);

        // Ambil semua kategori unik untuk filter
        $categories = Campaign::distinct()->pluck('category');

        return view('campaigns.index', compact('campaigns', 'categories'));
    }

    /**
     * Tampilkan detail satu campaign beserta donasi terbaru
     */
    public function show(Campaign $campaign)
    {
        // Cek apakah campaign masih aktif
        if ($campaign->status !== 'active') {
            abort(404);
        }

        // Ambil 10 donasi terverifikasi terbaru untuk ditampilkan
        $donations = $campaign->donations()
            ->where('status', 'verified')
            ->latest()
            ->take(10)
            ->get();

        return view('campaigns.show', compact('campaign', 'donations'));
    }
}