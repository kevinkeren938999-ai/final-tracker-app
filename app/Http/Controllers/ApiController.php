<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Pastikan ini di-import

class ApiController extends Controller
{
    /**
     * Mengambil detail site berdasarkan Site ID untuk fitur autofill.
     * Kita akan asumsikan data master site ada di dalam tabel tickets itu sendiri
     * untuk sementara waktu, dengan mengambil data unik yang terakhir dimasukkan.
     */
    public function getSiteDetails($site_id)
    {
        // Cari tiket terakhir yang cocok dengan site_id untuk mendapatkan data master
        $ticket = DB::table('tickets')
                    ->where('site_id', $site_id)
                    ->orderBy('created_at', 'desc')
                    ->first();

        if ($ticket) {
            return response()->json([
                'success' => true,
                'data'    => [
                    'tp_id'     => $ticket->tp_id,
                    'site_name' => $ticket->site_name,
                    'tp_name'   => $ticket->tp_name,
                ]
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Site not found'], 404);
    }
}
