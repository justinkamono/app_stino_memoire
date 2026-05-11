<?php

namespace App\Exports;

use App\Models\Article;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ArticlesExport implements FromCollection, WithHeadings, WithStyles
{
    /**
     * Retourne la collection des données à exporter
     */
    public function collection()
    {
        return Article::get()
            ->map(function ($article) {
                return [
                    $article->item_code,
                    $article->designation,
                    $article->category,
                    $article->unit_price,
                    $article->lead_time_days,
                    $article->current_stock,
                    $article->safety_stock,
                    $article->is_critical ? 'Oui' : 'Non',
                    $article->movements()->count(),
                ];
            });
    }

    /**
     * Définit les en-têtes des colonnes
     */
    public function headings(): array
    {
        return [
            'Code Article',
            'Désignation',
            'Catégorie',
            'Prix Unitaire',
            'Délai (jours)',
            'Stock Actuel',
            'Stock de Sécurité',
            'Article Critique',
            'Nombre de Mouvements',
        ];
    }

    /**
     * Applique des styles au fichier Excel
     */
    public function styles(Worksheet $sheet)
    {
        // Couleur de fond pour les en-têtes
        $sheet->getStyle('A1:I1')->applyFromArray([
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'color' => ['rgb' => 'F97316'], // Couleur orange
            ],
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 12,
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ]);

        // Ajuster la largeur des colonnes
        $sheet->getColumnDimension('A')->setWidth(15);
        $sheet->getColumnDimension('B')->setWidth(30);
        $sheet->getColumnDimension('C')->setWidth(12);
        $sheet->getColumnDimension('D')->setWidth(15);
        $sheet->getColumnDimension('E')->setWidth(15);
        $sheet->getColumnDimension('F')->setWidth(15);
        $sheet->getColumnDimension('G')->setWidth(18);
        $sheet->getColumnDimension('H')->setWidth(15);
        $sheet->getColumnDimension('I')->setWidth(20);

        return [];
    }
}
