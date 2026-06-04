<?php
// ===== app/Exports/BookExport.php =====
namespace App\Exports;

use App\Models\Book;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class BookExport implements FromCollection, WithHeadings, WithTitle
{
    public function collection()
    {
        return Book::with(['bookshelf', 'category'])->get()->map(function ($item, $index) {
            return [
                'No'        => $index + 1,
                'Judul'     => $item->title,
                'Pengarang' => $item->author,
                'Tahun'     => $item->year,
                'Penerbit'  => $item->publisher,
                'Kota'      => $item->city,
                'Rak'       => $item->bookshelf ? $item->bookshelf->name : '-',
                'Kategori'  => $item->category ? $item->category->category : '-',
            ];
        });
    }

    public function headings(): array
    {
        return ['No', 'Judul', 'Pengarang', 'Tahun', 'Penerbit', 'Kota', 'Rak', 'Kategori'];
    }

    public function title(): string
    {
        return 'Data Buku';
    }
}
