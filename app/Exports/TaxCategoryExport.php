<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class TaxCategoryExport implements FromView, WithEvents
{
    protected $company;
    protected $taxCategories;
    protected $headings;

    public function __construct($company, $taxCategories, $headings)
    {
        $this->company = $company;
        $this->taxCategories = $taxCategories;
        $this->headings = $headings;
    }

    public function view(): View
    {
        $rows = $this->taxCategories->map(function ($taxCategory) {
            return [
                $taxCategory->name,
                ucfirst($taxCategory->type ?? '-'),
                $taxCategory->cgst ?? '',
                $taxCategory->sgst ?? '',
                $taxCategory->igst ?? '',
            ];
        });
        
        return view('pages.masters.tax-category.export', [
            'companyName' => $this->company->print_name,
            'gstNumber'       => $this->company->gst_number,
            'reportTitle' => 'Tax Category Report',
            'headings'    => $this->headings,
            'rows'        => $rows,
        ]);
    }
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // ====== Company Name Row (Row 1) ======
                $sheet->mergeCells('A1:E1'); // Company Name
                $sheet->getStyle('A1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 18,
                        'name' => 'Times New Roman',
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);
                $sheet->getRowDimension(1)->setRowHeight(25);

                $sheet->getColumnDimension('A')->setWidth(50);

                // ====== GSTIN Row (Row 2) ======
                
                $sheet->mergeCells('A2:E2');
                $sheet->getStyle('A2')->applyFromArray([
                    'font' => [
                        'size' => 11,
                        'name' => 'Times New Roman',
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);
                $sheet->getRowDimension(2)->setRowHeight(15);

                // ====== Report Title Row (Row 3) ======
                $sheet->mergeCells('A3:E3');
                $sheet->getStyle('A3')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 12,
                        'name' => 'Times New Roman',
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);
                $sheet->getRowDimension(2)->setRowHeight(18);

                // ====== Headings Row (Row 3) ======
                $sheet->getStyle('A4:E4')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 11,
                        'name' => 'Times New Roman',
                    ],
                ]);
                $sheet->getRowDimension(3)->setRowHeight(18);

                // ====== Set Heading Width ======
                $sheet->getColumnDimension('B')->setWidth(20);
                $sheet->getColumnDimension('C')->setWidth(25);
                $sheet->getColumnDimension('D')->setWidth(25);
                $sheet->getColumnDimension('E')->setWidth(25);

                foreach (['C4', 'D4', 'E4'] as $cell) {
                    $sheet->getStyle($cell)->applyFromArray([
                        'font' => [
                            'bold' => true,
                        ],
                        'alignment' => [
                            'horizontal' => Alignment::HORIZONTAL_RIGHT,
                            'vertical' => Alignment::VERTICAL_CENTER,
                        ],
                    ]);
                }


                $lastRow = 4 + count($this->taxCategories);

                $sheet->getStyle('C5:C' . ($lastRow))->getNumberFormat()->setFormatCode('0.00');
                $sheet->getStyle('D4:D' . ($lastRow))->getNumberFormat()->setFormatCode('0.00');
                $sheet->getStyle('E4:E' . ($lastRow))->getNumberFormat()->setFormatCode('0.00');

            },
        ];
    }
}
