@extends('layouts.app')
@section('title', 'Edit Peminjaman')
@section('content')
<div class="card" style="max-width:600px">
    <div class="card-header bg-warning"><h5>Edit Peminjaman</h5></div>
    <div class="card-body">
        <form action="{{ route('loans.update', $loan) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label">Peminjam (NPM)</label>
                <select name="user_npm" class="form-select" required>
                    <option value="">-- Pilih Mahasiswa --</option>
                    @foreach($users as $user)
                        <option value="{{ $user->npm }}"
                            {{ old('user_npm', $loan->user_npm) == $user->npm ? 'selected' : '' }}>
                            {{ $user->npm }} - {{ $user->first_name }} {{ $user->last_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="row">
                <div class="col mb-3">
                    <label class="form-label">Tanggal Pinjam</label>
                    <input type="date" name="loan_at" class="form-control"
                           value="{{ old('loan_at', $loan->loan_at) }}" required>
                </div>
                <div class="col mb-3">
                    <label class="form-label">Tanggal Kembali</label>
                    <input type="date" name="return_at" class="form-control"
                           value="{{ old('return_at', $loan->return_at) }}">
                </div>
            </div>
            <a href="{{ route('loans.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-warning">Update</button>
        </form>
    </div>
</div>
@endsection
