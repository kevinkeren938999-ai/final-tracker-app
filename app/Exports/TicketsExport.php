<?php

namespace App\Exports;

use App\Models\Ticket;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class TicketsExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths, WithTitle, WithColumnFormatting
{
    public function collection()
    {
        return Ticket::with('pic')->get();
    }

    public function headings(): array
    {
        // Mengembalikan format header asli Anda
        return [
            'Requestor', 'Key', 'Site ID', 'TP ID', 'Site Name', 'TP Name', 'Activity',
            'New/Extend', 'CAF Permit Lama', 'Subcont', 'PIC',
            'Request Date', 'Plan Date', 'Release Date', 'Permit Start', 'Permit End',
            'No Permit', 'Status Permit', 'Remarks',
            'Link',
            'Nama PIC', 'No HP PIC', 'No ID PIC'
        ];
    }

    public function map($ticket): array
    {
        $formatDate = function ($date) {
            if (!$date) return null;
            return Date::PHPToExcel($date);
        };

        // Mengembalikan format mapping sesuai permintaan Anda
        return [
            'Kevin',
            '',
            $ticket->site_id,
            $ticket->tp_id,
            $ticket->site_name,
            $ticket->tp_name,
            $ticket->activity,
            $ticket->new_extend,
            $ticket->caf_permit_lama,
            $ticket->subcont,
            '', // <-- Kolom PIC di tengah dikosongkan sesuai permintaan
            $formatDate($ticket->request_date),
            $formatDate($ticket->plan_date),
            $formatDate($ticket->release_date),
            $formatDate($ticket->permit_start),
            $formatDate($ticket->permit_end),
            $ticket->no_permit,
            $ticket->status_permit,
            $ticket->remarks,
            $ticket->link_file,
            $ticket->pic->name ?? 'N/A', // <-- Data Nama PIC diisi di sini
            $ticket->pic->phone ?? 'N/A', // <-- Data No HP PIC diisi di sini
            'N/A', // Kolom No ID PIC tidak ada di database
        ];
    }
    
    public function columnFormats(): array
    {
        // Mengembalikan format kolom asli Anda
        return [
            'L' => 'dd-mmm-yy', 'M' => 'dd-mmm-yy', 'N' => 'dd-mmm-yy',
            'O' => 'dd-mmm-yy', 'P' => 'dd-mmm-yy',
            'W' => '0',
        ];
    }

    public function columnWidths(): array
    {
        // Mengembalikan lebar kolom asli Anda
        return [
            'A' => 15, 'B' => 5, 'C' => 23, 'D' => 14, 'E' => 30, 'F' => 44,
            'G' => 11, 'H' => 10, 'I' => 5, 'J' => 5, 'K' => 20,
            'L' => 15, 'M' => 15, 'N' => 15, 'O' => 15, 'P' => 15,
            'Q' => 35, 'R' => 13, 'S' => 20, 'T' => 7, 'U' => 20,
            'V' => 20, 'W' => 20,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $cellRange = 'A1:' . $sheet->getHighestColumn() . $sheet->getHighestRow();
        $sheet->getStyle($cellRange)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        $sheet->getStyle($cellRange)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle($cellRange)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

        return [
            1    => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 12],
                'fill' => [
                    'fillType'   => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '2C3E50'],
                ],
            ],
        ];
    }
    
    public function title(): string
    {
        return 'Data Tickets';
    }
}
