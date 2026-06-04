@extends('layouts.app')
@section('title', 'Edit Buku')
@section('content')
<div class="card" style="max-width:600px">
    <div class="card-header bg-warning"><h5>Edit Buku</h5></div>
    <div class="card-body">
        <form action="{{ route('books.update', $book) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label">Judul Buku</label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                       value="{{ old('title', $book->title) }}" required>
                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="row">
                <div class="col mb-3">
                    <label class="form-label">Pengarang</label>
                    <input type="text" name="author" class="form-control @error('author') is-invalid @enderror"
                           value="{{ old('author', $book->author) }}" required>
                </div>
                <div class="col mb-3">
                    <label class="form-label">Tahun Terbit</label>
                    <input type="number" name="year" class="form-control @error('year') is-invalid @enderror"
                           value="{{ old('year', $book->year) }}" min="1900" max="{{ date('Y') }}" required>
                </div>
            </div>
            <div class="row">
                <div class="col mb-3">
                    <label class="form-label">Penerbit</label>
                    <input type="text" name="publisher" class="form-control"
                           value="{{ old('publisher', $book->publisher) }}" required>
                </div>
                <div class="col mb-3">
                    <label class="form-label">Kota</label>
                    <input type="text" name="city" class="form-control"
                           value="{{ old('city', $book->city) }}" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Rak Buku</label>
                <select name="bookshelf_id" class="form-select" required>
                    <option value="">-- Pilih Rak --</option>
                    @foreach($bookshelves as $shelf)
                        <option value="{{ $shelf->id }}"
                            {{ old('bookshelf_id', $book->bookshelf_id) == $shelf->id ? 'selected' : '' }}>
                            {{ $shelf->code }} - {{ $shelf->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="category_id" class="form-select">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}"
                            {{ old('category_id', $book->category_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->category }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Cover Buku</label>
                @if($book->cover)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $book->cover) }}" height="80" class="rounded">
                    </div>
                @endif
                <input type="file" name="cover" class="form-control" accept="image/*">
                <small class="text-muted">Kosongkan jika tidak ingin mengubah cover.</small>
            </div>
            <a href="{{ route('books.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-warning">Update</button>
        </form>
    </div>
</div>
@endsection
