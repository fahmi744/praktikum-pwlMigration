{{-- resources/views/bookshelves/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Rak Buku')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-bookshelf"></i> Data Rak Buku</h4>
    <div>
        <a href="{{ route('bookshelves.exportExcel') }}" class="btn btn-success btn-sm">
            <i class="bi bi-file-earmark-excel"></i> Export Excel
        </a>
        <a href="{{ route('bookshelves.exportPdf') }}" class="btn btn-danger btn-sm">
            <i class="bi bi-file-earmark-pdf"></i> Export PDF
        </a>
        <a href="{{ route('bookshelves.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle"></i> Tambah
        </a>
    </div>
</div>
<table class="table table-bordered table-hover">
    <thead class="table-primary">
        <tr><th>#</th><th>Kode</th><th>Nama Rak</th><th>Jumlah Buku</th><th>Aksi</th></tr>
    </thead>
    <tbody>
        @forelse($bookshelves as $i => $shelf)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td><span class="badge bg-secondary">{{ $shelf->code }}</span></td>
            <td>{{ $shelf->name }}</td>
            <td>{{ $shelf->books_count }}</td>
            <td>
                <a href="{{ route('bookshelves.edit', $shelf) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil"></i> Edit
                </a>
                <form action="{{ route('bookshelves.destroy', $shelf) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Hapus rak ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i> Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="5" class="text-center">Belum ada data rak buku.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
