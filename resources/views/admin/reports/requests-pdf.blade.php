<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Request Campaign</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #333; }
        .header { background: #1a6b3c; color: white; padding: 20px; text-align: center; margin-bottom: 20px; }
        .header h1 { font-size: 20px; }
        table { width: 100%; border-collapse: collapse; }
        thead tr { background: #1a6b3c; color: white; }
        th, td { padding: 8px; border: 1px solid #ddd; font-size: 10px; }
        tbody tr:nth-child(even) { background: #f9f9f9; }
        .footer { margin-top: 30px; text-align: center; font-size: 10px; color: #888; }
    </style>
</head>
<body>
    <div class="header">
        <h1>♥ DonasiKita</h1>
        <p>LAPORAN REQUEST CAMPAIGN</p>
        <p>Dicetak: {{ now()->format('d M Y, H:i') }} WIB</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Judul</th>
                <th>Pengaju</th>
                <th>Kategori</th>
                <th>Target</th>
                <th>Status</th>
                <th>Tanggal Ajuan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($requests as $i => $req)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($req->title, 35) }}</td>
                    <td>{{ $req->user->name }}</td>
                    <td>{{ ucfirst($req->category) }}</td>
                    <td>Rp {{ number_format($req->target_amount, 0, ',', '.') }}</td>
                    <td>{{ ucfirst($req->status) }}</td>
                    <td>{{ $req->created_at->format('d/m/Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>© {{ date('Y') }} DonasiKita — Laporan Request Campaign</p>
    </div>
</body>
</html>