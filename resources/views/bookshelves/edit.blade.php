@extends('layouts.app')
@section('title', 'Edit Rak Buku')
@section('content')
<div class="card" style="max-width:500px">
    <div class="card-header bg-warning"><h5>Edit Rak Buku</h5></div>
    <div class="card-body">
        <form action="{{ route('bookshelves.update', $bookshelf) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label">Kode Rak</label>
                <input type="text" name="code" maxlength="10"
                       class="form-control @error('code') is-invalid @enderror"
                       value="{{ old('code', $bookshelf->code) }}" required>
                @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Rak</label>
                <input type="text" name="name"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $bookshelf->name) }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <a href="{{ route('bookshelves.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-warning">Update</button>
        </form>
    </div>
</div>
@endsection
