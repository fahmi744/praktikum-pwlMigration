<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Book;
use App\Models\User;
use App\Models\LoanDetail;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LoanExport;
use Barryvdh\DomPDF\Facade\Pdf;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::with(['user', 'loanDetails.book'])->latest()->get();
        return view('loans.index', compact('loans'));
    }

    public function create()
    {
        $users = User::all();
        $books = Book::all();
        return view('loans.create', compact('users', 'books'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_npm'  => 'required|exists:users,npm',
            'loan_at'   => 'required|date',
            'return_at' => 'nullable|date|after_or_equal:loan_at',
            'books'     => 'required|array|min:1',
            'books.*'   => 'exists:books,id',
        ]);

        $loan = Loan::create([
            'user_npm'  => $request->user_npm,
            'loan_at'   => $request->loan_at,
            'return_at' => $request->return_at,
        ]);

        foreach ($request->books as $bookId) {
            LoanDetail::create([
                'loan_id'   => $loan->id,
                'book_id'   => $bookId,
                'is_return' => false,
            ]);
        }

        return redirect()->route('loans.index')->with('success', 'Peminjaman berhasil dicatat.');
    }

    public function show(Loan $loan)
    {
        $loan->load(['user', 'loanDetails.book', 'loanDetails.return']);
        return view('loans.show', compact('loan'));
    }

    public function edit(Loan $loan)
    {
        $users = User::all();
        $books = Book::all();
        $loan->load('loanDetails');
        return view('loans.edit', compact('loan', 'users', 'books'));
    }

    public function update(Request $request, Loan $loan)
    {
        $request->validate([
            'user_npm'  => 'required|exists:users,npm',
            'loan_at'   => 'required|date',
            'return_at' => 'nullable|date|after_or_equal:loan_at',
        ]);

        $loan->update($request->only('user_npm', 'loan_at', 'return_at'));
        return redirect()->route('loans.index')->with('success', 'Data peminjaman berhasil diperbarui.');
    }

    public function destroy(Loan $loan)
    {
        $loan->loanDetails()->delete();
        $loan->delete();
        return redirect()->route('loans.index')->with('success', 'Data peminjaman berhasil dihapus.');
    }

    public function exportExcel()
    {
        return Excel::download(new LoanExport, 'data-peminjaman.xlsx');
    }

    public function exportPdf()
    {
        $loans = Loan::with(['user', 'loanDetails.book'])->latest()->get();
        $pdf = Pdf::loadView('loans.pdf', compact('loans'))->setPaper('a4', 'landscape');
        return $pdf->download('data-peminjaman.pdf');
    }
}
