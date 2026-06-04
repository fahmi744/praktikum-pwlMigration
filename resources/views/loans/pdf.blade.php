<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; }
        h3 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #0d6efd; color: white; padding: 5px; }
        td { padding: 4px 5px; border: 1px solid #ccc; }
        tr:nth-child(even) td { background: #f0f4ff; }
        .badge-ok { background: #198754; color: white; padding: 2px 5px; border-radius: 3px; }
        .badge-no { background: #ffc107; color: black; padding: 2px 5px; border-radius: 3px; }
    </style>
</head>
<body>
    <h3>Laporan Data Peminjaman Buku</h3>
    <p>Dicetak pada: {{ now()->format('d/m/Y H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th>No</th><th>NPM</th><th>Nama</th><th>Judul Buku</th>
                <th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @foreach($loans as $loan)
                @foreach($loan->loanDetails as $detail)
                <tr>
                    <td>{{ $no++ }}</td>
                    <td>{{ $loan->user_npm }}</td>
                    <td>{{ $loan->user ? $loan->user->first_name . ' ' . $loan->user->last_name : '-' }}</td>
                    <td>{{ $detail->book ? $detail->book->title : '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($loan->loan_at)->format('d/m/Y') }}</td>
                    <td>{{ $loan->return_at ? \Carbon\Carbon::parse($loan->return_at)->format('d/m/Y') : '-' }}</td>
                    <td>
                        @if($detail->is_return)
                            <span class="badge-ok">Kembali</span>
                        @else
                            <span class="badge-no">Belum</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>
</body>
</html>
