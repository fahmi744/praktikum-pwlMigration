<?php

namespace App\Http\Controllers;

use App\Models\Bookshelf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\BookshelfExport;
use Barryvdh\DomPDF\Facade\Pdf;

class BookshelfController extends Controller
{
    public function index()
    {
        $bookshelves = Bookshelf::withCount('books')->get();
        return view('bookshelves.index', compact('bookshelves'));
    }

    public function create()
    {
        return view('bookshelves.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:10|unique:bookshelves,code',
            'name' => 'required|string|max:100',
        ]);

        Bookshelf::create($request->only('code', 'name'));
        return redirect()->route('bookshelves.index')->with('success', 'Rak buku berhasil ditambahkan.');
    }

    public function edit(Bookshelf $bookshelf)
    {
        return view('bookshelves.edit', compact('bookshelf'));
    }

    public function update(Request $request, Bookshelf $bookshelf)
    {
        $request->validate([
            'code' => 'required|string|max:10|unique:bookshelves,code,' . $bookshelf->id,
            'name' => 'required|string|max:100',
        ]);

        $bookshelf->update($request->only('code', 'name'));
        return redirect()->route('bookshelves.index')->with('success', 'Rak buku berhasil diperbarui.');
    }

    public function destroy(Bookshelf $bookshelf)
    {
        $bookshelf->delete();
        return redirect()->route('bookshelves.index')->with('success', 'Rak buku berhasil dihapus.');
    }

    public function exportExcel()
    {
        return Excel::download(new BookshelfExport, 'rak-buku.xlsx');
    }

    public function exportPdf()
    {
        $bookshelves = Bookshelf::withCount('books')->get();
        $pdf = Pdf::loadView('bookshelves.pdf', compact('bookshelves'));
        return $pdf->download('rak-buku.pdf');
    }
}
