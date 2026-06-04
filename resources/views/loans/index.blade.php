@extends('layouts.app')
@section('title', 'Peminjaman')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-journal-text"></i> Data Peminjaman</h4>
    <div>
        <a href="{{ route('loans.exportExcel') }}" class="btn btn-success btn-sm">
            <i class="bi bi-file-earmark-excel"></i> Export Excel
        </a>
        <a href="{{ route('loans.exportPdf') }}" class="btn btn-danger btn-sm">
            <i class="bi bi-file-earmark-pdf"></i> Export PDF
        </a>
        <a href="{{ route('loans.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle"></i> Tambah
        </a>
    </div>
</div>
<table class="table table-bordered table-hover table-sm">
    <thead class="table-primary">
        <tr><th>#</th><th>NPM</th><th>Nama</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Jumlah Buku</th><th>Aksi</th></tr>
    </thead>
    <tbody>
        @forelse($loans as $i => $loan)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $loan->user_npm }}</td>
            <td>{{ $loan->user ? $loan->user->first_name . ' ' . $loan->user->last_name : '-' }}</td>
            <td>{{ \Carbon\Carbon::parse($loan->loan_at)->format('d/m/Y') }}</td>
            <td>{{ $loan->return_at ? \Carbon\Carbon::parse($loan->return_at)->format('d/m/Y') : '-' }}</td>
            <td>{{ $loan->loanDetails->count() }} buku</td>
            <td>
                <a href="{{ route('loans.show', $loan) }}" class="btn btn-info btn-sm text-white">
                    <i class="bi bi-eye"></i>
                </a>
                <a href="{{ route('loans.edit', $loan) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil"></i>
                </a>
                <form action="{{ route('loans.destroy', $loan) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Hapus data peminjaman ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="7" class="text-center">Belum ada data peminjaman.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
