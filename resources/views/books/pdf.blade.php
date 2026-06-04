<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; }
        h3 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #0d6efd; color: white; padding: 5px; font-size: 11px; }
        td { padding: 4px 5px; border: 1px solid #ccc; }
        tr:nth-child(even) td { background: #f0f4ff; }
    </style>
</head>
<body>
    <h3>Data Buku Perpustakaan</h3>
    <p>Dicetak pada: {{ now()->format('d/m/Y H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th>No</th><th>Judul</th><th>Pengarang</th><th>Tahun</th>
                <th>Penerbit</th><th>Kota</th><th>Rak</th><th>Kategori</th>
            </tr>
        </thead>
        <tbody>
            @foreach($books as $i => $book)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $book->title }}</td>
                <td>{{ $book->author }}</td>
                <td>{{ $book->year }}</td>
                <td>{{ $book->publisher }}</td>
                <td>{{ $book->city }}</td>
                <td>{{ $book->bookshelf ? $book->bookshelf->name : '-' }}</td>
                <td>{{ $book->category ? $book->category->category : '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <p style="text-align:right;font-size:10px;margin-top:8px">Total: {{ $books->count() }} buku</p>
</body>
</html>
