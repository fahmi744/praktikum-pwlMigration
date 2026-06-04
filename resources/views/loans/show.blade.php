@extends('layouts.app')
@section('title', 'Detail Peminjaman')
@section('content')
<div class="card">
    <div class="card-header bg-info text-white d-flex justify-content-between">
        <h5>Detail Peminjaman #{{ $loan->id }}</h5>
        <a href="{{ route('loans.index') }}" class="btn btn-light btn-sm">Kembali</a>
    </div>
    <div class="card-body">
        <table class="table table-borderless" style="max-width:400px">
            <tr><th>NPM</th><td>: {{ $loan->user_npm }}</td></tr>
            <tr><th>Nama</th><td>: {{ $loan->user ? $loan->user->first_name . ' ' . $loan->user->last_name : '-' }}</td></tr>
            <tr><th>Tgl Pinjam</th><td>: {{ \Carbon\Carbon::parse($loan->loan_at)->format('d/m/Y') }}</td></tr>
            <tr><th>Tgl Kembali</th><td>: {{ $loan->return_at ? \Carbon\Carbon::parse($loan->return_at)->format('d/m/Y') : '-' }}</td></tr>
        </table>
        <h6 class="mt-3">Daftar Buku:</h6>
        <table class="table table-bordered table-sm">
            <thead class="table-secondary">
                <tr><th>#</th><th>Judul Buku</th><th>Status</th></tr>
            </thead>
            <tbody>
                @foreach($loan->loanDetails as $i => $detail)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $detail->book ? $detail->book->title : '-' }}</td>
                    <td>
                        @if($detail->is_return)
                            <span class="badge bg-success">Sudah Kembali</span>
                        @else
                            <span class="badge bg-warning text-dark">Belum Kembali</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
