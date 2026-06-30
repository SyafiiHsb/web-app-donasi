<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel campaigns menyimpan semua campaign donasi aktif
     */
    public function up(): void
    {
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Pembuat campaign
            $table->string('title');
            $table->text('description');
            $table->string('image')->nullable();
            $table->decimal('target_amount', 15, 2);       // Target dana (contoh: 5000000.00)
            $table->decimal('collected_amount', 15, 2)->default(0); // Dana terkumpul
            $table->date('start_date');
            $table->date('end_date');
            $table->enum('status', ['active', 'completed', 'cancelled'])->default('active');
            $table->string('category')->default('umum');
            $table->boolean('is_featured')->default(false); // Tampilkan di halaman utama
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaigns');
    }
};