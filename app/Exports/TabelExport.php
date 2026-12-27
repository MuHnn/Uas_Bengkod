<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\{FromArray, WithHeadings, ShouldAutoSize, WithCustomValueBinder};
use PhpOffice\PhpSpreadsheet\Cell\{Cell, DataType, DefaultValueBinder};

class TabelExport extends DefaultValueBinder implements FromArray, WithHeadings, ShouldAutoSize, WithCustomValueBinder
{
    public function __construct(private array $judulKolom, private array $baris) {}

    public function headings(): array { return $this->judulKolom; }
    public function array(): array { return $this->baris; }

    // Teks tetap teks, agar No KTP/HP tidak berubah jadi 3,3E+15
    public function bindValue(Cell $cell, $value): bool
    {
        if (is_string($value)) {
            $cell->setValueExplicit($value, DataType::TYPE_STRING);
            return true;
        }
        return parent::bindValue($cell, $value);
    }
}
