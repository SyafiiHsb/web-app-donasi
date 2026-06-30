<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminCampaignController extends Controller
{
    /**
     * Daftar semua campaign dengan pagination
     */
    public function index()
    {
        $campaigns = Campaign::with('user')
            ->latest()
            ->paginate(10);

        return view('admin.campaigns.index', compact('campaigns'));
    }

    /**
     * Form tambah campaign baru oleh admin
     */
    public function create()
    {
        return view('admin.campaigns.create');
    }

    /**
     * Simpan campaign baru dari admin
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'         => ['required', 'string', 'max:255'],
            'description'   => ['required', 'string'],
            'target_amount' => ['required', 'numeric', 'min:100000'],
            'start_date'    => ['required', 'date'],
            'end_date'      => ['required', 'date', 'after:start_date'],
            'category'      => ['required', 'string'],
            'image'         => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'is_featured'   => ['boolean'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('campaigns', 'public');
        }

        Campaign::create([
            'user_id'       => auth()->id(),
            'title'         => $request->title,
            'description'   => $request->description,
            'target_amount' => $request->target_amount,
            'start_date'    => $request->start_date,
            'end_date'      => $request->end_date,
            'category'      => $request->category,
            'image'         => $imagePath,
            'is_featured'   => $request->boolean('is_featured'),
            'status'        => 'active',
        ]);

        return redirect()->route('admin.campaigns.index')
            ->with('success', 'Campaign berhasil ditambahkan!');
    }

    /**
     * Form edit campaign
     */
    public function edit(Campaign $campaign)
    {
        return view('admin.campaigns.edit', compact('campaign'));
    }

    /**
     * Update data campaign
     */
    public function update(Request $request, Campaign $campaign)
    {
        $request->validate([
            'title'         => ['required', 'string', 'max:255'],
            'description'   => ['required', 'string'],
            'target_amount' => ['required', 'numeric', 'min:100000'],
            'start_date'    => ['required', 'date'],
            'end_date'      => ['required', 'date', 'after:start_date'],
            'category'      => ['required', 'string'],
            'status'        => ['required', 'in:active,completed,cancelled'],
            'image'         => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        // Ganti gambar jika ada upload baru
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($campaign->image) {
                Storage::disk('public')->delete($campaign->image);
            }
            $campaign->image = $request->file('image')->store('campaigns', 'public');
        }

        $campaign->update([
            'title'         => $request->title,
            'description'   => $request->description,
            'target_amount' => $request->target_amount,
            'start_date'    => $request->start_date,
            'end_date'      => $request->end_date,
            'category'      => $request->category,
            'status'        => $request->status,
            'is_featured'   => $request->boolean('is_featured'),
            'image'         => $campaign->image,
        ]);

        return redirect()->route('admin.campaigns.index')
            ->with('success', 'Campaign berhasil diperbarui!');
    }

    /**
     * Hapus campaign beserta gambarnya
     */
    public function destroy(Campaign $campaign)
    {
        // Hapus gambar dari storage jika ada
        if ($campaign->image) {
            Storage::disk('public')->delete($campaign->image);
        }

        $campaign->delete();

        return redirect()->route('admin.campaigns.index')
            ->with('success', 'Campaign berhasil dihapus!');
    }
}