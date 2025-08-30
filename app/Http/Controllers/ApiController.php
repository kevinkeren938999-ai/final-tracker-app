<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApiController extends Controller
{
    /**
     * Mengambil detail site berdasarkan Site ID, Site Name, atau TP ID.
     */
    public function getSiteDetails(Request $request)
    {
        $request->validate([
            'search_by' => 'required|string|in:site_id,site_name,tp_id,tp_name',
            'search_term' => 'required|string',
        ]);

        $searchBy = $request->input('search_by');
        $searchTerm = $request->input('search_term');

        $masterSite = DB::table('master_sites') 
                        ->where($searchBy, 'LIKE', '%' . $searchTerm . '%')
                        ->first();

        if ($masterSite) {
            return response()->json([
                'success' => true,
                'data'    => [
                    'site_id'   => $masterSite->site_id,
                    'tp_id'     => $masterSite->tp_id,
                    'site_name' => $masterSite->site_name,
                    'tp_name'   => $masterSite->tp_name,
                ]
            ]);
        }
        
        return response()->json(['success' => false, 'message' => 'Data not found'], 404);
    }

    /**
     * Fungsi untuk mencari PIC untuk fitur autocomplete (Ini sudah benar).
     */
    public function searchPics(Request $request)
    {
        $searchTerm = $request->input('term', '');

        $pics = DB::table('pics')
                    ->where('name', 'LIKE', '%' . $searchTerm . '%')
                    ->limit(10)
                    ->get(['id', 'name']);
        
        $results = [];
        foreach($pics as $pic) {
            $results[] = [
                'id'    => $pic->id,
                'label' => $pic->name,
                'value' => $pic->name
            ];
        }

        return response()->json($results);
    }
    
    // ▼▼▼ FUNGSI BARU DITAMBAHKAN DI SINI ▼▼▼
    /**
     * Memeriksa apakah sebuah site memerlukan SIM khusus.
     */
    public function checkSiteSim($site_id)
    {
        // Cari site di tabel master_sites berdasarkan site_id
        $site = DB::table('master_sites')->where('site_id', $site_id)->first();

        if ($site && $site->sim_type) {
            // Jika site ditemukan dan punya tipe SIM, kirim jawaban sukses
            return response()->json([
                'requires_sim' => true,
                'sim_type' => $site->sim_type
            ]);
        } else {
            // Jika site tidak ditemukan atau tidak punya tipe SIM, kirim jawaban gagal
            return response()->json([
                'requires_sim' => false
            ]);
        }
    }
    // ▲▲▲ AKHIR FUNGSI BARU ▲▲▲
}