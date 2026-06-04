<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Bookshelf;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\BookExport;
use Barryvdh\DomPDF\Facade\Pdf;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with(['bookshelf', 'category'])->get();
        return view('books.index', compact('books'));
    }

    public function create()
    {
        $bookshelves = Bookshelf::all();
        $categories  = Category::all();
        return view('books.create', compact('bookshelves', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'        => 'required|string|max:200',
            'author'       => 'required|string|max:100',
            'year'         => 'required|digits:4|integer',
            'publisher'    => 'required|string|max:100',
            'city'         => 'required|string|max:100',
            'bookshelf_id' => 'required|exists:bookshelves,id',
            'category_id'  => 'nullable|exists:categories,id',
            'cover'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->except('cover');

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        Book::create($data);
        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Book $book)
    {
        $bookshelves = Bookshelf::all();
        $categories  = Category::all();
        return view('books.edit', compact('book', 'bookshelves', 'categories'));
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title'        => 'required|string|max:200',
            'author'       => 'required|string|max:100',
            'year'         => 'required|digits:4|integer',
            'publisher'    => 'required|string|max:100',
            'city'         => 'required|string|max:100',
            'bookshelf_id' => 'required|exists:bookshelves,id',
            'category_id'  => 'nullable|exists:categories,id',
            'cover'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->except('cover');

        if ($request->hasFile('cover')) {
            if ($book->cover) {
                Storage::disk('public')->delete($book->cover);
            }
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $book->update($data);
        return redirect()->route('books.index')->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Book $book)
    {
        if ($book->cover) {
            Storage::disk('public')->delete($book->cover);
        }
        $book->delete();
        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus.');
    }

    public function exportExcel()
    {
        return Excel::download(new BookExport, 'data-buku.xlsx');
    }

    public function exportPdf()
    {
        $books = Book::with(['bookshelf', 'category'])->get();
        $pdf = Pdf::loadView('books.pdf', compact('books'))->setPaper('a4', 'landscape');
        return $pdf->download('data-buku.pdf');
    }
}
