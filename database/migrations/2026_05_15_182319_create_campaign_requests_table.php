<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel campaign_requests menyimpan pengajuan campaign dari user
     * Setelah disetujui admin, data otomatis masuk ke tabel campaigns
     */
    public function up(): void
    {
        Schema::create('campaign_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('description');
            $table->string('image')->nullable();
            $table->decimal('target_amount', 15, 2);
            $table->date('start_date');
            $table->date('end_date');
            $table->string('category')->default('umum');
            $table->text('reason');                              // Alasan pengajuan campaign
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('admin_note')->nullable();              // Catatan penolakan/persetujuan
            $table->foreignId('campaign_id')->nullable()->constrained()->onDelete('set null'); // Jika disetujui
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaign_requests');
    }
};