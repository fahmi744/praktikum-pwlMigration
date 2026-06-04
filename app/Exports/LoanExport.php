<?php
// ===== app/Exports/LoanExport.php =====
namespace App\Exports;

use App\Models\Loan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class LoanExport implements FromCollection, WithHeadings, WithTitle
{
    public function collection()
    {
        $rows = [];
        $no = 1;

        foreach (Loan::with(['user', 'loanDetails.book'])->get() as $loan) {
            foreach ($loan->loanDetails as $detail) {
                $rows[] = [
                    'No'           => $no++,
                    'NPM'          => $loan->user_npm,
                    'Nama'         => $loan->user ? $loan->user->first_name . ' ' . $loan->user->last_name : '-',
                    'Judul Buku'   => $detail->book ? $detail->book->title : '-',
                    'Tgl Pinjam'   => $loan->loan_at,
                    'Tgl Kembali'  => $loan->return_at ?? '-',
                    'Status'       => $detail->is_return ? 'Sudah Kembali' : 'Belum Kembali',
                ];
            }
        }

        return collect($rows);
    }

    public function headings(): array
    {
        return ['No', 'NPM', 'Nama', 'Judul Buku', 'Tgl Pinjam', 'Tgl Kembali', 'Status'];
    }

    public function title(): string
    {
        return 'Data Peminjaman';
    }
}
