<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        h3 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { background: #0d6efd; color: white; padding: 6px; }
        td { padding: 5px; border: 1px solid #ccc; }
        tr:nth-child(even) td { background: #f0f4ff; }
        .footer { text-align: right; margin-top: 10px; font-size: 10px; color: #666; }
    </style>
</head>
<body>
    <h3>Data Kategori Buku</h3>
    <p>Dicetak pada: {{ now()->format('d/m/Y H:i') }}</p>
    <table>
        <thead>
            <tr><th>No</th><th>Kategori</th></tr>
        </thead>
        <tbody>
            @foreach($categories as $i => $cat)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $cat->category }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="footer">Total: {{ $categories->count() }} kategori</div>
</body>
</html>
