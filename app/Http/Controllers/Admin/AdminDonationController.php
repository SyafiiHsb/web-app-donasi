<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\Campaign;
use Illuminate\Http\Request;

class AdminDonationController extends Controller
{
    /**
     * Daftar semua donasi dengan filter status
     */
    public function index(Request $request)
    {
        $query = Donation::with(['user', 'campaign']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $donations = $query->latest()->paginate(15);

        return view('admin.donations.index', compact('donations'));
    }

    /**
     * Detail satu donasi untuk diverifikasi admin
     */
    public function show(Donation $donation)
    {
        $donation->load(['user', 'campaign']);
        return view('admin.donations.show', compact('donation'));
    }

    /**
     * Verifikasi donasi: update status dan tambah ke total campaign
     */
    public function verify(Request $request, Donation $donation)
    {
        $request->validate([
            'status'     => ['required', 'in:verified,rejected'],
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        // Jika sebelumnya pending dan sekarang disetujui
        if ($donation->status === 'pending' && $request->status === 'verified') {
            // Tambahkan jumlah donasi ke total campaign
            $donation->campaign->increment('collected_amount', $donation->amount);
        }

        // Jika sebelumnya verified dan sekarang ditolak (revoke)
        if ($donation->status === 'verified' && $request->status === 'rejected') {
            // Kurangi jumlah donasi dari total campaign
            $donation->campaign->decrement('collected_amount', $donation->amount);
        }

        $donation->update([
            'status'     => $request->status,
            'admin_note' => $request->admin_note,
        ]);

        return redirect()->route('admin.donations.index')
            ->with('success', 'Status donasi berhasil diperbarui!');
    }
}