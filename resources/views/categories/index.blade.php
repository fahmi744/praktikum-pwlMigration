@extends('layouts.app')
@section('title', 'Kategori')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-tags"></i> Data Kategori</h4>
    <div>
        <a href="{{ route('categories.exportExcel') }}" class="btn btn-success btn-sm">
            <i class="bi bi-file-earmark-excel"></i> Export Excel
        </a>
        <a href="{{ route('categories.exportPdf') }}" class="btn btn-danger btn-sm">
            <i class="bi bi-file-earmark-pdf"></i> Export PDF
        </a>
        <a href="{{ route('categories.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle"></i> Tambah
        </a>
    </div>
</div>
<table class="table table-bordered table-hover">
    <thead class="table-primary">
        <tr><th>#</th><th>Kategori</th><th>Aksi</th></tr>
    </thead>
    <tbody>
        @forelse($categories as $i => $cat)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $cat->category }}</td>
            <td>
                <a href="{{ route('categories.edit', $cat) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil"></i> Edit
                </a>
                <form action="{{ route('categories.destroy', $cat) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Hapus kategori ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i> Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="3" class="text-center">Belum ada data kategori.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
