<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Donasi</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #333; }
        .header { background: #1a6b3c; color: white; padding: 20px; text-align: center; margin-bottom: 20px; }
        .header h1 { font-size: 20px; margin-bottom: 5px; }
        .header p { font-size: 11px; opacity: 0.85; }
        .info-row { display: flex; justify-content: space-between; margin-bottom: 15px; padding: 10px 15px; background: #f8f9fa; border-radius: 5px; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        thead tr { background-color: #1a6b3c; color: white; }
        th, td { padding: 8px 10px; text-align: left; border: 1px solid #ddd; font-size: 10px; }
        tbody tr:nth-child(even) { background-color: #f5f5f5; }
        .status-verified { color: #1a6b3c; font-weight: bold; }
        .status-pending  { color: #e67e22; font-weight: bold; }
        .status-rejected { color: #e74c3c; font-weight: bold; }
        .total-row { background: #e8f5e9 !important; font-weight: bold; }
        .footer { margin-top: 30px; text-align: center; font-size: 10px; color: #888; }
        .summary { margin: 15px 0; padding: 12px 15px; background: #e8f5e9; border-left: 4px solid #1a6b3c; }
        .summary h3 { color: #1a6b3c; font-size: 13px; margin-bottom: 5px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>♥ DonasiKita</h1>
        <p>LAPORAN DATA DONASI</p>
        <p>Dicetak: {{ now()->format('d M Y, H:i') }} WIB</p>
    </div>

    <div class="info-row">
        <span><strong>Periode:</strong> {{ $startDate }} s/d {{ $endDate }}</span>
        <span><strong>Total Transaksi:</strong> {{ $donations->count() }}</span>
        <span><strong>Terverifikasi:</strong> {{ $donations->where('status','verified')->count() }}</span>
    </div>

    <div class="summary">
        <h3>Total Dana Terverifikasi: Rp {{ number_format($totalAmount, 0, ',', '.') }}</h3>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Donatur</th>
                <th>Campaign</th>
                <th>Jumlah</th>
                <th>Metode</th>
                <th>Status</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($donations as $index => $donation)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $donation->user->name }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($donation->campaign->title, 35) }}</td>
                    <td>Rp {{ number_format($donation->amount, 0, ',', '.') }}</td>
                    <td>{{ str_replace('_',' ', ucfirst($donation->payment_method)) }}</td>
                    <td class="status-{{ $donation->status }}">{{ ucfirst($donation->status) }}</td>
                    <td>{{ $donation->created_at->format('d/m/Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="7" style="text-align:center; padding:20px;">Tidak ada data donasi.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="3" style="text-align:right;">TOTAL TERVERIFIKASI:</td>
                <td colspan="4">Rp {{ number_format($totalAmount, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>Dokumen ini digenerate secara otomatis oleh sistem DonasiKita</p>
        <p>© {{ date('Y') }} DonasiKita — Platform Donasi Terpercaya</p>
    </div>
</body>
</html>