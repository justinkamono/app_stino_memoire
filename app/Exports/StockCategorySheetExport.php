<?php

namespace App\Exports;

use App\Models\Stock;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StockCategorySheetExport implements FromQuery, WithTitle, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $categoryName;

    public function __construct(string $categoryName)
    {
        $this->categoryName = $categoryName;
    }

    public function query()
    {
        $query = Stock::query();

        switch ($this->categoryName) {
            case 'Ruptures':
                $query->where('stock_on_hand', '<=', 0)
                      ->whereRaw('(COALESCE(ai_predicted_demand, 0) > 0 OR COALESCE(calculated_reorder_point, 0) > 0 OR COALESCE(avg_monthly_consumption, 0) > 0)');
                break;

            case 'Inactifs':
                $query->where('stock_on_hand', '<=', 0)
                      ->whereRaw('(COALESCE(ai_predicted_demand, 0) <= 0 AND COALESCE(calculated_reorder_point, 0) <= 0 AND COALESCE(avg_monthly_consumption, 0) <= 0)');
                break;

            case 'Sous ROP':
                $query->where('stock_on_hand', '>', 0)
                      ->whereRaw('stock_on_hand <= COALESCE(calculated_reorder_point, 0)');
                break;

            case 'Morts':
                $query->where('stock_on_hand', '>', 0)
                      ->whereRaw('stock_on_hand > COALESCE(calculated_reorder_point, 0)')
                      ->whereRaw('COALESCE(calculated_reorder_point, 0) <= 0')
                      ->whereRaw('COALESCE(avg_monthly_consumption, 0) <= 0');
                break;

            case 'Sains':
                $query->where('stock_on_hand', '>', 0)
                      ->whereRaw('stock_on_hand > COALESCE(calculated_reorder_point, 0)')
                      ->whereRaw('(COALESCE(calculated_reorder_point, 0) > 0 OR COALESCE(avg_monthly_consumption, 0) > 0)');
                break;
        }

        return $query->orderBy('article_code');
    }

    public function title(): string
    {
        return $this->categoryName;
    }

    public function headings(): array
    {
        return [
            'Code Article',
            'Désignation',
            'Catégorie',
            'Entrepôt',
            'Stock Actuel',
            'Consommation Moy. Mensuelle',
            'Point de Commande (ROP)',
            'Prédiction IA (Demande)',
            'Statut',
            'Délai de Livraison (Jours)',
            'Valeur du Stock'
        ];
    }

    /**
    * @param Stock $stock
    */
    public function map($stock): array
    {
        return [
            $stock->article_code,
            $stock->designation,
            $stock->category_class,
            $stock->warehouse,
            $stock->stock_on_hand,
            $stock->avg_monthly_consumption,
            $stock->calculated_reorder_point,
            $stock->ai_predicted_demand,
            $this->categoryName,
            $stock->lead_time_days,
            $stock->inventory_value,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $color = '4F46E5';
        switch ($this->categoryName) {
            case 'Sains': $color = '10B981'; break;
            case 'Sous ROP': $color = 'F59E0B'; break;
            case 'Ruptures': $color = 'EF4444'; break;
            case 'Inactifs': $color = '94A3B8'; break;
            case 'Morts': $color = '475569'; break;
        }

        return [
            1    => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => $color]],
            ],
        ];
    }
}
