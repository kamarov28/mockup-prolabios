<?php

namespace App\Services\Catalog;

use App\Models\Principal;
use App\Models\ProductCategory;
use App\Models\Sector;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ProductTemplateGenerator
{
    /**
     * Generate standard multi-sheet Excel (.xlsx) template for bulk product import.
     */
    public function generate(): Spreadsheet
    {
        $spreadsheet = new Spreadsheet;
        $spreadsheet->getProperties()
            ->setCreator('PT. Prolabios Mitra Analitika')
            ->setTitle('Template Import Produk Katalog Prolabios')
            ->setSubject('Katalog Produk');

        // -------------------------------------------------------------
        // Sheet 1: Data Produk
        // -------------------------------------------------------------
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Produk');

        $headers = [
            'A' => ['Nomor Katalog', 18],
            'B' => ['Nama Produk *', 35],
            'C' => ['Kategori *', 22],
            'D' => ['Subkategori', 25],
            'E' => ['Harga (Rp)', 18],
            'F' => ['Stok', 12],
            'G' => ['Prinsipal', 22],
            'H' => ['Sektor Industri', 25],
            'I' => ['Kemasan', 18],
            'J' => ['Fungsi', 30],
            'K' => ['Metode Referensi', 25],
            'L' => ['URL Cover Gambar', 30],
            'M' => ['URL Datasheet PDF', 30],
            'N' => ['URL MSDS PDF', 30],
            'O' => ['Deskripsi Produk', 45],
        ];

        foreach ($headers as $col => [$title, $width]) {
            $sheet->setCellValue("{$col}1", $title);
            $sheet->getColumnDimension($col)->setWidth($width);
        }

        // Header Styling (Ruby Red accent, white text, bold)
        $sheet->getStyle('A1:O1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 10.5,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'A6171C'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(30);

        // Contoh baris sampel
        $samples = [
            [
                'A' => '610152',
                'B' => 'Nutrient Agar 500g',
                'C' => 'microbiology',
                'D' => 'dehydrated-culture-media',
                'E' => 1500000,
                'F' => 50,
                'G' => 'Merck KGaA',
                'H' => 'Pharma & Biotech, Food & Beverage',
                'I' => '500 g',
                'J' => 'Isolasi dan kultivasi umum mikroorganisme',
                'K' => 'ISO 11133',
                'L' => '',
                'M' => '',
                'N' => '',
                'O' => 'Nutrient Agar digunakan untuk isolasi dan kultivasi umum mikroorganisme di laboratorium.',
            ],
            [
                'A' => 'PD-90',
                'B' => 'Petri Dish 90mm Sterile (Pack of 20)',
                'C' => 'microbiology',
                'D' => 'consumables',
                'E' => 125000,
                'F' => 200,
                'G' => '',
                'H' => 'Semua Sektor',
                'I' => 'Pack of 20',
                'J' => 'Wadah pembiakan kultur mikrobiologi',
                'K' => 'Standar ISO 9001',
                'L' => '',
                'M' => '',
                'N' => '',
                'O' => 'Cawan petri steril diameter 90mm bahan polistiren bening berkualitas tinggi.',
            ],
        ];

        $r = 2;
        foreach ($samples as $sample) {
            foreach ($sample as $col => $val) {
                if ($col === 'E' || $col === 'F') {
                    $sheet->setCellValue("{$col}{$r}", $val);
                } else {
                    $sheet->setCellValueExplicit("{$col}{$r}", (string) $val, DataType::TYPE_STRING);
                }
            }
            $r++;
        }

        // Format angka harga di kolom E
        $sheet->getStyle('E2:E3')->getNumberFormat()->setFormatCode('#,##0');
        $sheet->getStyle('F2:F3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getStyle('A2:A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Border halus pada baris contoh
        $sheet->getStyle('A2:O3')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN)->getColor()->setRGB('E5E7EB');

        // -------------------------------------------------------------
        // Sheet 2: Panduan & Referensi
        // -------------------------------------------------------------
        $refSheet = $spreadsheet->createSheet();
        $refSheet->setTitle('Panduan & Referensi');

        // Judul Panduan
        $refSheet->setCellValue('A1', 'PANDUAN & DAFTAR REFERENSI IMPORT PRODUK');
        $refSheet->getStyle('A1')->getFont()->setBold(true)->setSize(13)->setColor(new Color('A6171C'));
        $refSheet->mergeCells('A1:F1');

        $rules = [
            '1. Kolom Nama Produk (*) dan Kategori (*) adalah kolom wajib diisi. Baris tanpa nama atau kategori akan otomatis dilewati.',
            '2. Format Harga: Tulis hanya angka murni (contoh: 1500000). Jangan menambahkan teks "Rp", titik, atau spasi.',
            '3. Format Stok: Tulis angka bulat (contoh: 25). Jika kosong, otomatis bernilai 0.',
            '4. Duplikasi Data: Jika Nama Produk atau Nomor Katalog sudah ada di database, baris tersebut akan otomatis dilewati (skip).',
            '5. Kolom Kategori dapat diisi dengan Kunci Kategori (contoh: microbiology) atau Nama Kategori (contoh: Microbiology).',
            '6. Kolom Sektor dapat diisi dengan nama sektor dipisah koma (contoh: Pharma & Biotech, Food & Beverage).',
        ];

        $ruleRow = 3;
        foreach ($rules as $rule) {
            $refSheet->setCellValue("A{$ruleRow}", $rule);
            $refSheet->getStyle("A{$ruleRow}")->getFont()->setSize(9.5)->setColor(new Color('334155'));
            $ruleRow++;
        }

        // Tabel Referensi Kategori
        $startCatRow = $ruleRow + 2;
        $refSheet->setCellValue("A{$startCatRow}", 'KODE KATEGORI');
        $refSheet->setCellValue("B{$startCatRow}", 'NAMA KATEGORI RESMI');
        $refSheet->getStyle("A{$startCatRow}:B{$startCatRow}")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 10],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E293B']],
        ]);

        $categories = ProductCategory::whereNull('parent_id')->orderBy('name')->get();
        $catRow = $startCatRow + 1;
        foreach ($categories as $cat) {
            $refSheet->setCellValue("A{$catRow}", $cat->key);
            $refSheet->setCellValue("B{$catRow}", $cat->name);
            $catRow++;
        }

        // Tabel Referensi Sektor
        $startSecRow = $startCatRow;
        $refSheet->setCellValue("D{$startSecRow}", 'ID');
        $refSheet->setCellValue("E{$startSecRow}", 'NAMA SEKTOR INDUSTRI');
        $refSheet->getStyle("D{$startSecRow}:E{$startSecRow}")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 10],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E293B']],
        ]);

        $sectors = Sector::orderBy('id')->get();
        $secRow = $startSecRow + 1;
        foreach ($sectors as $sec) {
            $refSheet->setCellValue("D{$secRow}", $sec->id);
            $refSheet->setCellValue("E{$secRow}", $sec->name);
            $secRow++;
        }

        // Tabel Referensi Prinsipal
        $startPrRow = max($catRow, $secRow) + 2;
        $refSheet->setCellValue("A{$startPrRow}", 'ID');
        $refSheet->setCellValue("B{$startPrRow}", 'NAMA PRINSIPAL TERDAFTAR');
        $refSheet->getStyle("A{$startPrRow}:B{$startPrRow}")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 10],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E293B']],
        ]);

        $principals = Principal::orderBy('name')->get();
        $prRow = $startPrRow + 1;
        if ($principals->isEmpty()) {
            $refSheet->setCellValue("A{$prRow}", '-');
            $refSheet->setCellValue("B{$prRow}", '(Belum ada data prinsipal khusus)');
        } else {
            foreach ($principals as $pr) {
                $refSheet->setCellValue("A{$prRow}", $pr->id);
                $refSheet->setCellValue("B{$prRow}", $pr->name);
                $prRow++;
            }
        }

        $refSheet->getColumnDimension('A')->setWidth(25);
        $refSheet->getColumnDimension('B')->setWidth(35);
        $refSheet->getColumnDimension('D')->setWidth(10);
        $refSheet->getColumnDimension('E')->setWidth(30);

        // Kembalikan fokus ke Sheet 1
        $spreadsheet->setActiveSheetIndex(0);

        return $spreadsheet;
    }
}
