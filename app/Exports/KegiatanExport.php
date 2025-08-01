<?php

namespace App\Exports;

use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Events\AfterSheet;

class KegiatanExport implements FromCollection, WithEvents, WithDrawings
{
    protected $data;
    protected $drawings = [];
    protected $rowHeights = [];

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        // Kita tidak gunakan ini untuk isi data langsung, datanya dihandle manual di AfterSheet
        return collect([]);
    }

    public function drawings(): array
    {
        $rowIndex = 3; // Data mulai dari baris ke-3
        foreach ($this->data as $item) {
            $maxHeight = 0;

            for ($i = 1; $i <= 4; $i++) {
                $fotoField = 'foto' . $i;
                if (!empty($item->$fotoField)) {
                    $path = storage_path('app/public/dokumentasi_kegiatan/' . $item->$fotoField);
                    if (file_exists($path)) {
                        $drawing = new Drawing();
                        $drawing->setPath($path);

                        list($width, $height) = getimagesize($path);
                        $maxWidth = 120;
                        $maxHeightAllowed = 100;
                        $scale = min($maxWidth / $width, $maxHeightAllowed / $height, 1);

                        $finalWidth = $width * $scale;
                        $finalHeight = $height * $scale;

                        $colIndex = 6 + ($i - 1); // Kolom F = 6
                        $colLetter = Coordinate::stringFromColumnIndex($colIndex);
                        $drawing->setCoordinates($colLetter . $rowIndex);
                        $drawing->setHeight($finalHeight);
                        $drawing->setOffsetX(20);
                        $drawing->setOffsetY(5);

                        $this->drawings[] = $drawing;
                        $maxHeight = max($maxHeight, $finalHeight);
                    }
                }
            }

            if ($maxHeight > 0) {
                $this->rowHeights[$rowIndex] = $maxHeight + 10;
            }

            $rowIndex++;
        }

        return $this->drawings;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // Judul laporan
                $sheet->setCellValue('A1', 'Laporan Kegiatan Pegawai');
                $sheet->mergeCells('A1:L1');
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
                $sheet->getStyle('A1')->getAlignment()->setHorizontal('center')->setVertical('center');

                // Header manual
                $headers = [
                    'Tanggal', 'Nama', 'Unit Kerja', 'Bidang', 'Uraian Kegiatan',
                    'Foto 1', 'Foto 2', 'Foto 3', 'Foto 4',
                    'Review Camat', 'Review Sekretaris Camat', 'Lampiran PDF'
                ];
                $sheet->fromArray($headers, null, 'A2');

                // Data mulai dari baris ke-3
                $rowIndex = 3;
                foreach ($this->data as $item) {
                    $sheet->setCellValue('A' . $rowIndex, Carbon::parse($item->tanggal)->format('d-m-Y'));
                    $sheet->setCellValue('B' . $rowIndex, $item->user->name ?? '-');
                    $sheet->setCellValue('C' . $rowIndex, $item->user->unitKerja->nama ?? '-');
                    $sheet->setCellValue('D' . $rowIndex, $item->bidang->nama ?? '-');
                    $sheet->setCellValue('E' . $rowIndex, $item->uraian_kegiatan);
                    $sheet->setCellValue('J' . $rowIndex, $item->review_camat ?? '-');
                    $sheet->setCellValue('K' . $rowIndex, $item->review_sekcam ?? '-');
                    if ($item->lampiran_pdf) {
                        $pdfUrl = asset('storage/lampiran_pdf/' . $item->lampiran_pdf);
                        $sheet->setCellValue("L{$rowIndex}", 'Lihat PDF');
                        $sheet->getCell("L{$rowIndex}")->getHyperlink()->setUrl($pdfUrl);
                    } else {
                        $sheet->setCellValue("L{$rowIndex}", '-');
                    }

                    $rowIndex++;
                }

                // Row height (gambar atau auto teks)
                for ($r = 3; $r < $rowIndex; $r++) {
                    if (isset($this->rowHeights[$r])) {
                        $sheet->getRowDimension($r)->setRowHeight($this->rowHeights[$r]);
                    } else {
                        $sheet->getRowDimension($r)->setRowHeight(-1);
                    }
                }

                // Lebar kolom
                $columnWidths = [
                    'A' => 15, 'B' => 20, 'C' => 25, 'D' => 20, 'E' => 35,
                    'F' => 18, 'G' => 18, 'H' => 18, 'I' => 18,
                    'J' => 30, 'K' => 30, 'L' => 45,
                ];

                foreach ($columnWidths as $col => $width) {
                    $sheet->getColumnDimension($col)->setWidth($width);
                }

                // Wrap text & Align
                $maxRow = $rowIndex - 1;
                $sheet->getStyle("A2:L{$maxRow}")->getAlignment()->setWrapText(true);
                $sheet->getStyle("A2:L{$maxRow}")->getAlignment()->setVertical('top');
                $sheet->getStyle("A2:E{$maxRow}")->getAlignment()->setHorizontal('left');
                $sheet->getStyle("J2:L{$maxRow}")->getAlignment()->setHorizontal('left');

                // Center gambar
                foreach (range('F', 'I') as $col) {
                    $sheet->getStyle("{$col}2:{$col}{$maxRow}")
                        ->getAlignment()
                        ->setHorizontal('center')
                        ->setVertical('center');
                }

                // Bold header
                $sheet->getStyle('A2:L2')->getFont()->setBold(true);
            },
        ];
    }
}
