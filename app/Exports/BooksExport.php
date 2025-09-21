<?php

namespace App\Exports;

use App\Models\Book;
use App\repositories\BookRepository;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BooksExport implements FromCollection, WithHeadings, ShouldAutoSize, WithStyles, WithMapping
{

    private BookRepository $bookRepository;

    public function __construct(BookRepository $bookRepository)
    {
        $this->bookRepository = $bookRepository;
    }

    /**
    * @return Collection
    */
    public function collection(): Collection
    {
        return $this->bookRepository->all();
    }

    public function headings(): array
    {
        return [
            'title',
            'year',
            'code',
            'country',
            'type',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1    => ['font' => ['bold' => true]],
        ];
    }

    public function map($row): array
    {
        return [
            $row->title,
            $row->year,
            $row->code,
            $row->country,
            $row->type,
        ];
    }
}
