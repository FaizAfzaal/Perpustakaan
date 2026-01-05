<?php

namespace App\Exports;

use App\Models\Loan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LoansExport implements FromCollection, WithHeadings, WithMapping
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Loan::with('book.author')->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'ID',
            'Judul Buku',
            'Penulis',
            'Nama Peminjam',
            'Email Peminjam',
            'Tanggal Pinjam',
            'Tanggal Kembali',
            'Tanggal Pengembalian',
            'Status',
        ];
    }

    /**
     * @param mixed $loan
     * @return array
     */
    public function map($loan): array
    {
        return [
            $loan->id,
            $loan->book->title ?? '-',
            $loan->book->author->name ?? '-',
            $loan->borrower_name,
            $loan->borrower_email,
            $loan->loan_date ? $loan->loan_date->format('d M Y') : '-',
            $loan->due_date ? $loan->due_date->format('d M Y') : '-',
            $loan->return_date ? $loan->return_date->format('d M Y') : '-',
            $loan->status === 'borrowed' ? 'Dipinjam' : 'Dikembalikan',
        ];
    }
}
