<?php
// ===== app/Exports/BookshelfExport.php =====
namespace App\Exports;

use App\Models\Bookshelf;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class BookshelfExport implements FromCollection, WithHeadings, WithTitle
{
    public function collection()
    {
        return Bookshelf::withCount('books')->get()->map(function ($item, $index) {
            return [
                'No'          => $index + 1,
                'Kode'        => $item->code,
                'Nama Rak'    => $item->name,
                'Jumlah Buku' => $item->books_count,
            ];
        });
    }

    public function headings(): array
    {
        return ['No', 'Kode', 'Nama Rak', 'Jumlah Buku'];
    }

    public function title(): string
    {
        return 'Data Rak Buku';
    }
}
