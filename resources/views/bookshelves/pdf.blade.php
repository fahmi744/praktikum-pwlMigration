<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        h3 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { background: #0d6efd; color: white; padding: 6px; }
        td { padding: 5px; border: 1px solid #ccc; text-align: center; }
        tr:nth-child(even) td { background: #f0f4ff; }
    </style>
</head>
<body>
    <h3>Data Rak Buku</h3>
    <p>Dicetak pada: {{ now()->format('d/m/Y H:i') }}</p>
    <table>
        <thead>
            <tr><th>No</th><th>Kode</th><th>Nama Rak</th><th>Jumlah Buku</th></tr>
        </thead>
        <tbody>
            @foreach($bookshelves as $i => $shelf)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $shelf->code }}</td>
                <td style="text-align:left">{{ $shelf->name }}</td>
                <td>{{ $shelf->books_count }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
