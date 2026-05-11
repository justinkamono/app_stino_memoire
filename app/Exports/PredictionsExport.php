<?php

namespace App\Exports;

use App\Models\Prediction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PredictionsExport implements FromCollection, WithHeadings, WithStyles
{
    /**
     * Retourne la collection des données à exporter
     */
    public function collection()
    {
        return Prediction::with('article')
            ->orderBy('prediction_date', 'desc')
            ->get()
            ->map(function ($prediction) {
                return [
                    $prediction->article->item_code,
                    $prediction->article->designation,
                    $prediction->article->category,
                    $prediction->predicted_demand,
                    $prediction->suggested_reorder_point,
                    $prediction->predicted_safety_stock,
                    $prediction->suggested_eoq,
                    round($prediction->confidence_score, 2) . '%',
                    $prediction->prediction_date->format('d/m/Y H:i'),
                    $prediction->target_period->format('m/Y'),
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
            'Demande Prédite',
            'Point de Commande',
            'Stock de Sécurité',
            'Quantité Optimale (EOQ)',
            'Score de Confiance',
            'Date de Prédiction',
            'Période Cible',
        ];
    }

    /**
     * Applique des styles au fichier Excel
     */
    public function styles(Worksheet $sheet)
    {
        // Couleur de fond pour les en-têtes
        $sheet->getStyle('A1:J1')->applyFromArray([
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'color' => ['rgb' => '7C3AED'], // Couleur violette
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
        $sheet->getColumnDimension('D')->setWidth(18);
        $sheet->getColumnDimension('E')->setWidth(18);
        $sheet->getColumnDimension('F')->setWidth(18);
        $sheet->getColumnDimension('G')->setWidth(18);
        $sheet->getColumnDimension('H')->setWidth(18);
        $sheet->getColumnDimension('I')->setWidth(20);
        $sheet->getColumnDimension('J')->setWidth(15);

        // Formater les lignes
        $sheet->getStyle('A2:J1000')->getAlignment()->setWrapText(true);

        return [];
    }
}
