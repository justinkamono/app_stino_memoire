<?php

namespace App\Exports;

use App\Models\Stock;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class StocksPredictionsExport implements WithMultipleSheets
{
    public function sheets(): array
    {
        $sheets = [];
        $categories = ['Sains', 'Sous ROP', 'Ruptures', 'Inactifs', 'Morts'];
        
        foreach ($categories as $category) {
            $sheets[] = new StockCategorySheetExport($category);
        }

        return $sheets;
    }
}
