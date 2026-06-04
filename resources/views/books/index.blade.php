@extends('layouts.app')
@section('title', 'Data Buku')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-book"></i> Data Buku</h4>
    <div>
        <a href="{{ route('books.exportExcel') }}" class="btn btn-success btn-sm">
            <i class="bi bi-file-earmark-excel"></i> Export Excel
        </a>
        <a href="{{ route('books.exportPdf') }}" class="btn btn-danger btn-sm">
            <i class="bi bi-file-earmark-pdf"></i> Export PDF
        </a>
        <a href="{{ route('books.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle"></i> Tambah
        </a>
    </div>
</div>
<table class="table table-bordered table-hover table-sm">
    <thead class="table-primary">
        <tr><th>#</th><th>Judul</th><th>Pengarang</th><th>Tahun</th><th>Penerbit</th><th>Rak</th><th>Aksi</th></tr>
    </thead>
    <tbody>
        @forelse($books as $i => $book)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $book->title }}</td>
            <td>{{ $book->author }}</td>
            <td>{{ $book->year }}</td>
            <td>{{ $book->publisher }}</td>
            <td>{{ $book->bookshelf ? $book->bookshelf->name : '-' }}</td>
            <td>
                <a href="{{ route('books.edit', $book) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil"></i>
                </a>
                <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Hapus buku ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="7" class="text-center">Belum ada data buku.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
