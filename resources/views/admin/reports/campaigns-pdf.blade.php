<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Campaign</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #333; }
        .header { background: #1a6b3c; color: white; padding: 20px; text-align: center; margin-bottom: 20px; }
        .header h1 { font-size: 20px; }
        table { width: 100%; border-collapse: collapse; }
        thead tr { background: #1a6b3c; color: white; }
        th, td { padding: 8px; border: 1px solid #ddd; font-size: 10px; }
        tbody tr:nth-child(even) { background: #f9f9f9; }
        .progress-bar { background: #e0e0e0; height: 8px; border-radius: 4px; }
        .progress-fill { background: #1a6b3c; height: 8px; border-radius: 4px; }
        .footer { margin-top: 30px; text-align: center; font-size: 10px; color: #888; }
        .summary { margin: 15px 0; padding: 12px; background: #e8f5e9; border-left: 4px solid #1a6b3c; }
    </style>
</head>
<body>
    <div class="header">
        <h1>♥ DonasiKita</h1>
        <p>LAPORAN DATA CAMPAIGN</p>
        <p>Dicetak: {{ now()->format('d M Y, H:i') }} WIB</p>
    </div>

    <div class="summary">
        <strong>Total Campaign: {{ $campaigns->count() }}</strong> |
        <strong>Total Target: Rp {{ number_format($totalTarget, 0, ',', '.') }}</strong> |
        <strong>Total Terkumpul: Rp {{ number_format($totalRaised, 0, ',', '.') }}</strong>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Judul Campaign</th>
                <th>Kategori</th>
                <th>Target</th>
                <th>Terkumpul</th>
                <th>Progress</th>
                <th>Status</th>
                <th>Berakhir</th>
            </tr>
        </thead>
        <tbody>
            @foreach($campaigns as $i => $campaign)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($campaign->title, 35) }}</td>
                    <td>{{ ucfirst($campaign->category) }}</td>
                    <td>Rp {{ number_format($campaign->target_amount, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($campaign->collected_amount, 0, ',', '.') }}</td>
                    <td>{{ $campaign->progress_percentage }}%</td>
                    <td>{{ ucfirst($campaign->status) }}</td>
                    <td>{{ $campaign->end_date->format('d/m/Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>© {{ date('Y') }} DonasiKita — Laporan Campaign</p>
    </div>
</body>
</html>