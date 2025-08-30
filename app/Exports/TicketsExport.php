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
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class TicketsExport implements FromCollection, WithHeadings, WithEvents, WithMapping, WithStyles, WithColumnWidths, WithTitle, WithColumnFormatting

{
    public function registerEvents(): array
    {
        return [
            // Event ini akan berjalan setelah sheet selesai dibuat
            AfterSheet::class => function(AfterSheet $event) {
                // Lakukan freeze di sel G2
                // Ini akan membekukan baris 1 dan kolom A-F
                $event->sheet->getDelegate()->freezePane('D2');
            },
        ];
    }


    public function collection()
    {
        return Ticket::with('pic')->get();
    }

    public function headings(): array
    {
        // PERBAIKAN: Menghapus 'No' dan 'ID'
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

        // PERBAIKAN: Menghapus nomor urut dan ID tiket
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
            '',
            $formatDate($ticket->request_date),
            $formatDate($ticket->plan_date),
            $formatDate($ticket->release_date),
            $formatDate($ticket->permit_start),
            $formatDate($ticket->permit_end),
            $ticket->no_permit,
            $ticket->status_permit,
            $ticket->remarks,
            $ticket->link_file,
            $ticket->pic->name ?? 'N/A',
            $ticket->pic->phone_number ?? 'N/A',
            $ticket->pic->pic_id_number ?? 'N/A',
        ];
    }
    
    public function columnFormats(): array
    {
        // PERBAIKAN: Mengembalikan format kolom ke format semula
        return [
            'L' => 'dd-mmm-yy', 'M' => 'dd-mmm-yy', 'N' => 'dd-mmm-yy',
            'O' => 'dd-mmm-yy', 'P' => 'dd-mmm-yy',
            'W' => '0',
        ];
    }

    public function columnWidths(): array
    {
        // PERBAIKAN: Mengembalikan lebar kolom ke format semula
        return [
            'A' => 15, 'B' => 5, 'C' => 23, 'D' => 14, 'E' => 30, 'F' => 44,
            'G' => 11, 'H' => 10, 'I' => 5, 'J' => 5, 'K' => 20,
            'L' => 11, 'M' => 11, 'N' => 11, 'O' => 11, 'P' => 11,
            'Q' => 25, 'R' => 10, 'S' => 15, 'T' => 7, 'U' => 25,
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