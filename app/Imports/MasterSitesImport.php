<?php

namespace App\Imports;

use App\Models\MasterSite;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class MasterSitesImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        // Menggunakan WithHeadingRow agar bisa mencari berdasarkan nama header
        // Pastikan nama header di file Excel Anda adalah: site_id, tp_id, site_name, tp_name
        return new MasterSite([
            'site_id'   => $row['site_id'],
            'tp_id'     => $row['tp_id'],
            'site_name' => $row['site_name'],
            'tp_name'   => $row['tp_name'],
        ]);
    }
}