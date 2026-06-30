<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'image',
        'target_amount',
        'collected_amount',
        'start_date',
        'end_date',
        'status',
        'category',
        'is_featured',
    ];

    /**
     * Casting otomatis tipe data
     */
    protected $casts = [
        'start_date'       => 'date',
        'end_date'         => 'date',
        'target_amount'    => 'decimal:2',
        'collected_amount' => 'decimal:2',
        'is_featured'      => 'boolean',
    ];

    /**
     * Relasi: Campaign dimiliki oleh satu user (pembuat)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi: Campaign memiliki banyak donasi
     */
    public function donations()
    {
        return $this->hasMany(Donation::class);
    }

    /**
     * Hitung persentase progress donasi
     * Contoh: terkumpul 2.500.000 dari target 5.000.000 = 50%
     */
    public function getProgressPercentageAttribute(): float
    {
        if ($this->target_amount <= 0) {
            return 0;
        }
        $percentage = ($this->collected_amount / $this->target_amount) * 100;
        return min(100, round($percentage, 1)); // Maksimal 100%
    }

    /**
     * Format jumlah target dalam rupiah
     */
    public function getFormattedTargetAttribute(): string
    {
        return 'Rp ' . number_format($this->target_amount, 0, ',', '.');
    }

    /**
     * Format jumlah terkumpul dalam rupiah
     */
    public function getFormattedCollectedAttribute(): string
    {
        return 'Rp ' . number_format($this->collected_amount, 0, ',', '.');
    }

    /**
     * Cek apakah campaign masih aktif dan belum berakhir
     */
    public function getIsActiveAttribute(): bool
    {
        return $this->status === 'active' && $this->end_date >= now()->toDateString();
    }

    /**
     * Hitung sisa hari campaign
     */
    public function getRemainingDaysAttribute(): int
    {
        return max(0, now()->diffInDays($this->end_date, false));
    }
}