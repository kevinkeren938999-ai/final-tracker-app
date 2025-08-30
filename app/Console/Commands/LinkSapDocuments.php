<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use App\Models\SapData;

class LinkSapDocuments extends Command
{
    /**
     * Nama dan signature dari console command.
     * 'app:link-sap-documents' adalah perintah yang akan kita jalankan di terminal.
     */
    protected $signature = 'app:link-sap-documents';

    /**
     * Deskripsi dari console command.
     */
    protected $description = 'Mencari file PDF di folder uploads dan menghubungkannya ke data SAP di database berdasarkan No. SAP';

    /**
     * Jalankan console command.
     */
    public function handle()
    {
        $this->info('Memulai proses menghubungkan dokumen SAP...');

        // 1. Tentukan folder sumber dan tujuan
        $sourceFolder = 'sap_uploads';
        $destinationFolder = 'sap_documents';

        // 2. Ambil semua file dari folder sumber
        $files = Storage::disk('public')->files($sourceFolder);

        if (empty($files)) {
            $this->warn('Tidak ada file yang ditemukan di folder storage/app/public/sap_uploads.');
            return 0;
        }

        // Buat progress bar untuk tampilan yang lebih baik
        $progressBar = $this->output->createProgressBar(count($files));
        $progressBar->start();

        $foundCount = 0;
        $notFoundCount = 0;

        foreach ($files as $filePath) {
            // 3. Ambil nama file tanpa ekstensi (ini adalah No. SAP)
            $noSap = pathinfo($filePath, PATHINFO_FILENAME);

            // 4. Cari data SAP di database dengan No. SAP yang cocok
            $sapData = SapData::where('no_sap', $noSap)->first();

            if ($sapData) {
                // 5. Jika ketemu, pindahkan file dan update path di database
                $newPath = $destinationFolder . '/' . basename($filePath);
                Storage::disk('public')->move($filePath, $newPath);

                $sapData->sap_document_path = $newPath;
                $sapData->save();
                $foundCount++;
            } else {
                // Jika tidak ketemu, laporkan sebagai peringatan
                $this->warn("\n Peringatan: Data SAP untuk No. SAP '{$noSap}' tidak ditemukan di database. File dilewati.");
                $notFoundCount++;
            }

            $progressBar->advance();
        }

        $progressBar->finish();
        $this->info("\n\nProses Selesai!");
        $this->info("{$foundCount} dokumen berhasil dihubungkan.");
        if ($notFoundCount > 0) {
            $this->warn("{$notFoundCount} dokumen tidak ditemukan padanannya di database.");
        }

        return 0;
    }
}