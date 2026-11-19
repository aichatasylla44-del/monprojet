<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ExcelExportService
{
    public function exportFormulaire($f)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        /* =========================
         * TITRE
         * ========================= */
        $sheet->setCellValue('A1', 'FORMULAIRE DE CREDIT');
        $sheet->mergeCells('A1:D1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');

        /* =========================
         * INFORMATIONS
         * ========================= */
        $data = [
            ['Date', $f->date],
            ['Ordonnateur', $f->utilisateur->nom.' '.$f->utilisateur->prenom],
            ['Code GE', $f->code_ge],
            ['Bénéficiaire', $f->noms_prenoms],
            ['Montant', number_format($f->montant).' FCFA'],
            ['Taux', $f->taux.' %'],
            ['Durée', $f->duree.' mois'],
            ['Indice', $f->indice ? 'Oui' : 'Non'],
            ['Probabilité réalisation', $f->probabilite_realisation.' %'],
            ['Probabilité probable', number_format($f->probabilite_probable, 2)],
            ['Type de crédit', $f->type_credit],
            ['Statut', $f->statut],
            ['Sort de l’opération', $f->sort_operation],
            ['Descriptif', $f->descriptif ?? '—'],
        ];

        $row = 3;
        foreach ($data as $item) {
            $sheet->setCellValue("A$row", $item[0]);
            $sheet->setCellValue("B$row", $item[1]);

            $sheet->getStyle("A$row")->getFont()->setBold(true);
            $sheet->mergeCells("B$row:D$row");

            $row++;
        }

        /* =========================
         * MISE EN FORME
         * ========================= */
        foreach (['A','B','C','D'] as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        /* =========================
         * EXPORT
         * ========================= */
        $writer = new Xlsx($spreadsheet);

        $fileName = 'formulaire_'.$f->id.'.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"$fileName\"");
        $writer->save('php://output');
        exit;
    }
}
