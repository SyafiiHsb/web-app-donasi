@extends('layouts.app')

@section('title', 'Form Donasi')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card p-4">
                <div class="text-center mb-4">
                    <i class="bi bi-heart-fill text-success display-5"></i>
                    <h4 class="fw-bold mt-2">Form Donasi</h4>
                    <p class="text-muted">{{ $campaign->title }}</p>
                </div>

                {{-- Info campaign --}}
                <div class="alert alert-light border-start border-success border-3 mb-4">
                    <div class="d-flex justify-content-between">
                        <span>Terkumpul: <strong class="text-success">{{ $campaign->formatted_collected }}</strong></span>
                        <span>Target: <strong>{{ $campaign->formatted_target }}</strong></span>
                    </div>
                    <div class="progress mt-2" style="height:6px;">
                        <div class="progress-bar" style="width:{{ $campaign->progress_percentage }}%"></div>
                    </div>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST"
                      action="{{ route('donations.store', $campaign) }}"
                      enctype="multipart/form-data">
                    @csrf

                    {{-- Jumlah donasi --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jumlah Donasi <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text fw-bold">Rp</span>
                            <input type="number"
                                   name="amount"
                                   class="form-control @error('amount') is-invalid @enderror"
                                   value="{{ old('amount') }}"
                                   placeholder="Minimal 10.000"
                                   min="10000" required>
                            @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        {{-- Tombol nominal cepat --}}
                        <div class="mt-2 d-flex gap-2 flex-wrap">
                            @foreach([50000, 100000, 250000, 500000] as $nominal)
                                <button type="button"
                                        class="btn btn-outline-success btn-sm nominal-btn"
                                        data-value="{{ $nominal }}">
                                    Rp {{ number_format($nominal, 0, ',', '.') }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    {{-- Metode pembayaran --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Metode Pembayaran <span class="text-danger">*</span></label>
                        <select name="payment_method" class="form-select @error('payment_method') is-invalid @enderror" required>
                            <option value="">-- Pilih Metode --</option>
                            <option value="transfer_bri" {{ old('payment_method')=='transfer_bri' ? 'selected' : '' }}>
                                Transfer BRI - 1234567890 (a.n DonasiKita)
                            </option>
                            <option value="transfer_bca" {{ old('payment_method')=='transfer_bca' ? 'selected' : '' }}>
                                Transfer BCA - 0987654321 (a.n DonasiKita)
                            </option>
                            <option value="transfer_mandiri" {{ old('payment_method')=='transfer_mandiri' ? 'selected' : '' }}>
                                Transfer Mandiri - 1122334455 (a.n DonasiKita)
                            </option>
                            <option value="gopay" {{ old('payment_method')=='gopay' ? 'selected' : '' }}>
                                GoPay - 081234567890
                            </option>
                        </select>
                        @error('payment_method')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Upload bukti transfer --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Bukti Transfer <span class="text-danger">*</span>
                        </label>
                        <input type="file"
                               name="payment_proof"
                               class="form-control @error('payment_proof') is-invalid @enderror"
                               accept="image/jpg,image/jpeg,image/png"
                               id="proofInput" required>
                        <small class="text-muted">Format: JPG/PNG, maks 2MB</small>
                        @error('payment_proof')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        {{-- Preview gambar --}}
                        <img id="proofPreview" src="#" alt="Preview"
                             class="img-fluid rounded mt-2 d-none" style="max-height:200px;">
                    </div>

                    {{-- Pesan dukungan --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Pesan Dukungan</label>
                        <textarea name="message"
                                  class="form-control"
                                  rows="3"
                                  placeholder="Tulis pesan dukungan (opsional)...">{{ old('message') }}</textarea>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-hijau btn-lg fw-bold">
                            <i class="bi bi-send me-2"></i>Kirim Donasi
                        </button>
                        <a href="{{ route('campaigns.show', $campaign) }}" class="btn btn-outline-secondary">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Tombol nominal cepat: isi otomatis field jumlah
    document.querySelectorAll('.nominal-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            document.querySelector('[name="amount"]').value = this.dataset.value;
            // Tandai tombol aktif
            document.querySelectorAll('.nominal-btn').forEach(b => b.classList.remove('btn-success', 'text-white'));
            this.classList.add('btn-success', 'text-white');
            this.classList.remove('btn-outline-success');
        });
    });

    // Preview gambar bukti transfer
    document.getElementById('proofInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('proofPreview');
                preview.src = e.target.result;
                preview.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush