<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DonationController extends Controller
{
    /**
     * Konstruktor: pastikan user sudah login
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Tampilkan form donasi untuk campaign tertentu
     */
    public function create(Campaign $campaign)
    {
        // Pastikan campaign masih aktif
        if ($campaign->status !== 'active' || $campaign->end_date < now()) {
            return redirect()->route('campaigns.show', $campaign)
                ->with('error', 'Campaign ini sudah tidak aktif.');
        }

        return view('donations.create', compact('campaign'));
    }

    /**
     * Proses dan simpan data donasi baru
     */
    public function store(Request $request, Campaign $campaign)
    {
        // Validasi form donasi
        $request->validate([
            'amount'         => ['required', 'numeric', 'min:10000'],
            'payment_proof'  => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'message'        => ['nullable', 'string', 'max:500'],
            'payment_method' => ['required', 'string'],
        ], [
            'amount.min'           => 'Minimum donasi adalah Rp 10.000',
            'payment_proof.required' => 'Bukti transfer wajib diunggah',
            'payment_proof.image'  => 'File harus berupa gambar',
            'payment_proof.max'    => 'Ukuran gambar maksimal 2MB',
        ]);

        // Upload bukti pembayaran ke storage
        $proofPath = $request->file('payment_proof')
            ->store('payment_proofs', 'public');

        // Simpan data donasi ke database
        Donation::create([
            'user_id'        => Auth::id(),
            'campaign_id'    => $campaign->id,
            'amount'         => $request->amount,
            'payment_proof'  => $proofPath,
            'message'        => $request->message,
            'payment_method' => $request->payment_method,
            'status'         => 'pending', // Menunggu verifikasi admin
        ]);

        return redirect()->route('user.dashboard')
            ->with('success', 'Donasi berhasil dikirim! Menunggu verifikasi admin.');
    }
}