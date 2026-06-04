<?php
// ===== app/Exports/CategoryExport.php =====
namespace App\Exports;

use App\Models\Category;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class CategoryExport implements FromCollection, WithHeadings, WithTitle
{
    public function collection()
    {
        return Category::all()->map(function ($item, $index) {
            return [
                'No'       => $index + 1,
                'Kategori' => $item->category,
            ];
        });
    }

    public function headings(): array
    {
        return ['No', 'Kategori'];
    }

    public function title(): string
    {
        return 'Data Kategori';
    }
}
