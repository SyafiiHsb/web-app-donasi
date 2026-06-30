<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\CampaignRequest;
use Illuminate\Http\Request;

class AdminRequestController extends Controller
{
    /**
     * Daftar semua request campaign
     */
    public function index(Request $request)
    {
        $query = CampaignRequest::with('user');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $requests = $query->latest()->paginate(10);

        return view('admin.requests.index', compact('requests'));
    }

    /**
     * Detail request campaign
     */
    public function show(CampaignRequest $campaignRequest)
    {
        $campaignRequest->load('user');
        return view('admin.requests.show', compact('campaignRequest'));
    }

    /**
     * Proses persetujuan atau penolakan request campaign
     * Jika disetujui: data otomatis dimasukkan ke tabel campaigns
     */
    public function process(Request $request, CampaignRequest $campaignRequest)
    {
        $request->validate([
            'action'     => ['required', 'in:approved,rejected'],
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        if ($request->action === 'approved') {
            // Buat campaign baru dari data request
            $campaign = Campaign::create([
                'user_id'       => $campaignRequest->user_id,
                'title'         => $campaignRequest->title,
                'description'   => $campaignRequest->description,
                'image'         => $campaignRequest->image,
                'target_amount' => $campaignRequest->target_amount,
                'start_date'    => $campaignRequest->start_date,
                'end_date'      => $campaignRequest->end_date,
                'category'      => $campaignRequest->category,
                'status'        => 'active',
            ]);

            // Update request dengan status approved dan link ke campaign
            $campaignRequest->update([
                'status'      => 'approved',
                'admin_note'  => $request->admin_note,
                'campaign_id' => $campaign->id, // Hubungkan ke campaign yang baru dibuat
            ]);

            return redirect()->route('admin.requests.index')
                ->with('success', 'Request disetujui! Campaign baru telah dibuat dan langsung aktif.');

        } else {
            // Tolak request dengan catatan
            $campaignRequest->update([
                'status'     => 'rejected',
                'admin_note' => $request->admin_note,
            ]);

            return redirect()->route('admin.requests.index')
                ->with('success', 'Request campaign telah ditolak.');
        }
    }
}