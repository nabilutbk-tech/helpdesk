<!DOCTYPE html>
<html>
<head>
    <title>Laporan FacilityDesk</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #005bbf; padding-bottom: 10px; }
        .header h1 { margin: 0; color: #005bbf; font-size: 24px; }
        .header p { margin: 5px 0 0 0; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f4f6f9; color: #333; font-weight: bold; }
        tr:nth-child(even) { background-color: #fafafa; }
        .badge { padding: 4px 8px; border-radius: 4px; color: white; font-size: 10px; font-weight: bold; }
        .bg-pending { background-color: #dc3545; }
        .bg-progress { background-color: #ffc107; color: #000; }
        .bg-resolved { background-color: #28a745; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Laporan Layanan FacilityDesk</h1>
        <p>Tanggal Cetak: {{ now()->format('d F Y - H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="10%">ID Tiket</th>
                <th width="15%">Tanggal</th>
                <th width="15%">Pelapor</th>
                <th width="20%">Kategori & Lokasi</th>
                <th width="30%">Kendala</th>
                <th width="10%">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tickets as $ticket)
            <tr>
                <td><strong>#TKT-{{ $ticket->id }}</strong></td>
                <td>{{ $ticket->created_at->format('d M Y') }}</td>
                <td>{{ $ticket->user->name }}</td>
                <td>
                    <strong>{{ $ticket->category }}</strong><br>
                    <span style="color: #666;">{{ $ticket->location }}</span>
                </td>
                <td>{{ $ticket->title }}</td>
                <td>
                    @if($ticket->status === 'pending')
                        <span class="badge bg-pending">PENDING</span>
                    @elseif($ticket->status === 'in_progress')
                        <span class="badge bg-progress">PROSES</span>
                    @else
                        <span class="badge bg-resolved">SELESAI</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>