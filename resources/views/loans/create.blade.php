@extends('layouts.app')
@section('title', 'Tambah Peminjaman')
@section('content')
<div class="card" style="max-width:600px">
    <div class="card-header bg-primary text-white"><h5>Tambah Peminjaman</h5></div>
    <div class="card-body">
        <form action="{{ route('loans.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Peminjam (NPM)</label>
                <select name="user_npm" class="form-select @error('user_npm') is-invalid @enderror" required>
                    <option value="">-- Pilih Mahasiswa --</option>
                    @foreach($users as $user)
                        <option value="{{ $user->npm }}" {{ old('user_npm') == $user->npm ? 'selected' : '' }}>
                            {{ $user->npm }} - {{ $user->first_name }} {{ $user->last_name }}
                        </option>
                    @endforeach
                </select>
                @error('user_npm')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="row">
                <div class="col mb-3">
                    <label class="form-label">Tanggal Pinjam</label>
                    <input type="date" name="loan_at" class="form-control @error('loan_at') is-invalid @enderror"
                           value="{{ old('loan_at', date('Y-m-d')) }}" required>
                    @error('loan_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col mb-3">
                    <label class="form-label">Tanggal Kembali (opsional)</label>
                    <input type="date" name="return_at" class="form-control"
                           value="{{ old('return_at') }}">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Buku yang Dipinjam</label>
                <select name="books[]" class="form-select @error('books') is-invalid @enderror" multiple size="6" required>
                    @foreach($books as $book)
                        <option value="{{ $book->id }}"
                            {{ in_array($book->id, old('books', [])) ? 'selected' : '' }}>
                            {{ $book->title }} ({{ $book->author }})
                        </option>
                    @endforeach
                </select>
                <small class="text-muted">Tahan Ctrl untuk pilih lebih dari satu buku.</small>
                @error('books')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <a href="{{ route('loans.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>
@endsection
