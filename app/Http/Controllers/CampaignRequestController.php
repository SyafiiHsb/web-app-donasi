<?php

namespace App\Http\Controllers;

use App\Models\CampaignRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CampaignRequestController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Tampilkan form pengajuan campaign baru oleh user
     */
    public function create()
    {
        return view('campaign-requests.create');
    }

    /**
     * Simpan pengajuan campaign dari user
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'         => ['required', 'string', 'max:255'],
            'description'   => ['required', 'string', 'min:100'],
            'target_amount' => ['required', 'numeric', 'min:100000'],
            'start_date'    => ['required', 'date', 'after_or_equal:today'],
            'end_date'      => ['required', 'date', 'after:start_date'],
            'category'      => ['required', 'string'],
            'reason'        => ['required', 'string', 'min:50'],
            'image'         => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        // Upload gambar jika ada
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('campaign-requests', 'public');
        }

        CampaignRequest::create([
            'user_id'       => Auth::id(),
            'title'         => $request->title,
            'description'   => $request->description,
            'target_amount' => $request->target_amount,
            'start_date'    => $request->start_date,
            'end_date'      => $request->end_date,
            'category'      => $request->category,
            'reason'        => $request->reason,
            'image'         => $imagePath,
            'status'        => 'pending',
        ]);

        return redirect()->route('user.dashboard')
            ->with('success', 'Pengajuan campaign berhasil dikirim! Menunggu review admin.');
    }
}