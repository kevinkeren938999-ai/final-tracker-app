<?php

namespace App\Http\Controllers; // <-- PERBAIKAN DI SINI

use App\Models\Ticket;
use App\Models\Pic;
use Illuminate\Http\Request;
use App\Exports\TicketsExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\SapData;
use PDF;
use ZipArchive;
use App\Models\MasterSite;

class TicketController extends Controller
{
    /**
     * Menampilkan semua tiket.
     */
    public function index(Request $request)
    {
        $query = Ticket::with(['pic', 'site']); // Eager load relasi

        if ($request->has('search') && $request->search != '') {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('site_id', 'like', '%' . $searchTerm . '%')
                  ->orWhere('site_name', 'like', '%' . $searchTerm . '%')
                  ->orWhereHas('pic', function ($picQuery) use ($searchTerm) {
                      $picQuery->where('name', 'like', '%' . $searchTerm . '%');
                  });
            });
        }

        // ▼▼▼ GANTI BARIS DI BAWAH INI ▼▼▼
        $tickets = $query->latest('request_date')->paginate(30);

        return view('tickets.index', compact('tickets'));
    }

    public function waitingTickets()
{
    // PERBAIKAN: Ganti paginate(10) menjadi get() untuk mengambil semua data
    $tickets = Ticket::where('status_permit', 'Waiting')->latest()->get();
    return view('tickets.tickets-waiting', compact('tickets'));
}
    public function export()
    {
        // 1. Buat nama file dinamis yang Anda inginkan
        $namaFile = 'Permit Tracker GIT (' . now()->format('Y-m-d') . ').xlsx';

        // 2. Panggil Class Export Anda dengan nama file yang baru.
        //    Class TicketsExport Anda akan mengambil datanya sendiri.
        return Excel::download(new TicketsExport, $namaFile);
    }

    public function create()
    {
        $pics = Pic::all(); // 1. Ambil semua data PIC dari database
        return view('tickets.create', compact('pics')); // 2. Kirim variabel $pics ke view
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'site_id' => 'required|string|max:255',
            'tp_id' => 'nullable|string|max:255',
            'site_name' => 'nullable|string|max:255',
            'tp_name' => 'nullable|string|max:255',
            'activity' => 'required|string',
            'new_extend' => 'required|string',
            'pic_id' => 'nullable|exists:pics,id',
            'pic_name' => 'nullable|string|max:255',
            'request_date' => 'required|date',
            'plan_date' => 'nullable|date',
            'release_date' => 'nullable|date',
            'permit_start' => 'nullable|date',
            'permit_end' => 'nullable|date',
            'no_permit' => 'nullable|string|max:255',
            'status_permit' => 'required|string',
            'remarks' => 'nullable|string',
        ]);

        if (empty($validatedData['pic_id']) && !empty($validatedData['pic_name'])) {
            $newPic = Pic::firstOrCreate(['name' => $validatedData['pic_name']]);
            $validatedData['pic_id'] = $newPic->id;
        }

        Ticket::create($validatedData);

        return redirect()->route('tickets.index')
                         ->with('success', 'Tiket berhasil dibuat!');
    }

    public function show(Ticket $ticket)
    {
        return view('tickets.show', compact('ticket'));
    }

    public function edit(Ticket $ticket)
    {
        $pics = Pic::all();
        return view('tickets.edit', compact('ticket', 'pics'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        $validatedData = $request->validate([
            'site_id' => 'required|string|max:255',
            'tp_id' => 'nullable|string|max:255',
            'site_name' => 'nullable|string|max:255',
            'tp_name' => 'nullable|string|max:255',
            'activity' => 'required|string',
            'new_extend' => 'required|string',
            'pic_id' => 'nullable|exists:pics,id',
            'pic_name' => 'nullable|string|max:255',
            'request_date' => 'required|date',
            'plan_date' => 'nullable|date',
            'release_date' => 'nullable|date',
            'permit_start' => 'nullable|date',
            'permit_end' => 'nullable|date',
            'no_permit' => 'nullable|string|max:255',
            'status_permit' => 'required|string',
            'remarks' => 'nullable|string',
        ]);

        if (empty($validatedData['pic_id']) && !empty($validatedData['pic_name'])) {
            $newPic = Pic::firstOrCreate(['name' => $validatedData['pic_name']]);
            $validatedData['pic_id'] = $newPic->id;
        }

        $ticket->update($validatedData);

        return redirect()->route('tickets.index')->with('success', 'Tiket berhasil diperbarui!');
    }

    public function destroy(Ticket $ticket)
    {
        $ticket->delete();
        return redirect()->route('tickets.index')->with('success', 'Tiket berhasil dihapus!');
    }

    public function generateSim(\App\Models\Ticket $ticket)
{
    // Cek keamanan dasar, pastikan tiket punya tipe SIM
    if (!$ticket->site || !$ticket->site->sim_type) {
        return redirect()->back()->with('error', 'Tipe SIM tidak ditemukan untuk tiket ini.');
    }

    // Ambil tipe dari database (misal: 'tbg', 'cmi', 'pst')
    $templateType = $ticket->site->sim_type;

    // Ambil data PIC dan partnernya
    $primary_pic = $ticket->pic;
    $partner_pic = null;
    if ($primary_pic && $primary_pic->partner_id) {
        $partner_pic = \App\Models\Pic::find($primary_pic->partner_id);
    }

    // =================================================================
    // == PERCABANGAN UTAMA: PDF ATAU EXCEL? ===========================
    // =================================================================

    if (in_array($templateType, ['tbg', 'cmi', 'persada'])) {
        // --- INI ADALAH BLOK UNTUK SEMUA JENIS PDF ---

        // Tentukan path template secara dinamis
        $templatePath = storage_path('app/templates/sim_' . $templateType . '_template.pdf');
        if (!file_exists($templatePath)) {
            return redirect()->back()->with('error', 'Template PDF untuk ' . strtoupper($templateType) . ' tidak ditemukan.');
        }

        // Inisiasi "mesin" PDF hanya sekali
        $pdf = new \setasign\Fpdi\Fpdi();
        $pdf->setSourceFile($templatePath);

        // --- Proses Halaman 1 ---
        $pdf->AddPage();
        $templateId1 = $pdf->importPage(1);
        $pdf->useTemplate($templateId1, ['adjustPageSize' => true]);
        $pdf->SetTextColor(0, 0, 0);

        // -- Percabangan untuk menulis data sesuai koordinat masing-masing template --
        if ($templateType == 'tbg') {
            // ▼▼ KODE KOORDINAT UNTUK TBG (SUDAH BENAR) ▼▼
            $pdf->SetFont('Times', '', 11);
            if ($primary_pic) {
                $pdf->SetXY(37, 54);
                $pdf->MultiCell(40, 5, $primary_pic->name);
                $pdf->SetXY(93, 54);
                $pdf->MultiCell(30, 5, $primary_pic->phone_number); // Lebar disesuaikan
                $pdf->SetXY(123, 54);
                $pdf->MultiCell(40, 5, $primary_pic->pic_id_number); // Lebar disesuaikan
            }
            if ($partner_pic) {
                $pdf->SetXY(37, 67);
                $pdf->MultiCell(40, 5, $partner_pic->name);
                $pdf->SetXY(93, 67);
                $pdf->MultiCell(30, 5, $partner_pic->phone_number);
                $pdf->SetXY(123, 67);
                $pdf->MultiCell(40, 5, $partner_pic->pic_id_number);
            }
            $pdf->SetFont('Times', '', 10);
            $pdf->SetXY(90, 86.8);
            $pdf->MultiCell(100, 5, $ticket->activity);
            $masaBerlaku = \Carbon\Carbon::parse($ticket->permit_start)->locale('id')->format('d F Y') . ' - ' . \Carbon\Carbon::parse($ticket->permit_end)->locale('id')->format('d F Y');
            $pdf->SetXY(90, 90.8);
            $pdf->MultiCell(100, 5, $masaBerlaku);
            $pdf->SetXY(56, 133);
            $pdf->MultiCell(35, 5, $ticket->site_id);
            $pdf->SetXY(110, 133);
            $pdf->MultiCell(28, 5, $ticket->site_name);
            $pdf->SetXY(34, 133);
            $pdf->MultiCell(35, 5, $ticket->tp_id);
            $pdf->SetXY(88, 133);
            $pdf->MultiCell(35, 5, $ticket->tp_id);

        } elseif ($templateType == 'cmi') {
            // ▼▼ KODE KOORDINAT UNTUK CMI (TUGAS ANDA UNTUK MENYESUAIKAN) ▼▼
            $pdf->SetFont('Times', '', 11);
            // Menulis Paragraf Dinamis
            $tanggalMulai = \Carbon\Carbon::parse($ticket->permit_start)->locale('id')->format('d F Y');
            $tanggalSelesai = \Carbon\Carbon::parse($ticket->permit_end)->locale('id')->format('d F Y');
            $paragraf = "Sehubungan dengan adanya pekerjaan " . $ticket->activity . ". Waktu pelaksanaan yang kami ajukan pada tanggal " . $tanggalMulai . " - " . $tanggalSelesai . ", maka kami mohon agar kami diberikan ijin untuk melaksanakan pekerjaan sebagaimana yang dimaksud site dibawah ini.";
            $pdf->SetXY(21, 75); // <-- SESUAIKAN
            $pdf->MultiCell(168, 5, $paragraf); // <-- SESUAIKAN

            // Menulis info surat, site, dan PIC dengan koordinat CMI
            $paragraf = "Di Tempat";
            $pdf->SetXY(111, 155);
            $pdf->MultiCell(20, 5, $paragraf);
            // ... (lanjutkan kode SetXY dan MultiCell yang sudah Anda ukur untuk CMI) ...
        }
        // Anda bisa tambahkan: elseif ($templateType == 'persada') { ... } di sini

        // --- Proses Halaman 2 (jika ada) ---
        $pageCount = $pdf->setSourceFile($templatePath);
        if ($pageCount > 1) {
            $pdf->AddPage();
            $templateId2 = $pdf->importPage(2);
            $pdf->useTemplate($templateId2, ['adjustPageSize' => true]);
            
            if ($templateType == 'tbg') {
                $pdf->SetFont('Helvetica', '', 10);
                $pdf->SetXY(40, 222.5);
                $pdf->Cell(0, 0, 'Semarang, ' . now()->locale('id')->format('d F Y'));
            }
            // Tambahkan else if di sini jika halaman 2 CMI/Persada perlu tulisan
        }

        // Kirim hasil PDF
        $fileName = 'SIM_' . strtoupper($templateType) . '_' . $ticket->site_id . '.pdf';
        return $pdf->Output('I', $fileName);

    } elseif ($templateType == 'pst') {
        // --- INI ADALAH BLOK UNTUK EXCEL ---
        return $this->generatePstExcel($ticket);

    } else {
        // Jika tipe tidak dikenal
        return redirect()->back()->with('error', 'Tidak ada aksi yang ditentukan untuk tipe SIM: ' . strtoupper($templateType));
    }
}

public function generatePstExcel(\App\Models\Ticket $ticket)
{
    // Logika untuk membuat file Excel akan kita tulis di sini
    // setelah Anda memberikan contoh format Excel-nya.
    return "Fitur Excel untuk PST. Siap membuat laporan untuk Site ID: " . $ticket->site_id;
}

public function checkSapData(Request $request)
{
    // Validasi bahwa site_id ada di request
    $request->validate(['site_id' => 'required']);

    // Cari data SAP berdasarkan site_id
    $sapData = SapData::where('site_id', $request->site_id)->get();

    if ($sapData) {
        // Jika data ditemukan, kirim kembali sebagai JSON
        return response()->json($sapData);
    }

    // Jika tidak ditemukan, kirim respon kosong
    return response()->json(null, 404);
}

// di dalam TicketController.php

public function uploadPermit(Request $request, Ticket $ticket)
{
    // 1. Validasi file yang diupload
    $request->validate([
        'permit_document' => 'required|file|mimes:pdf,jpg,png|max:2048', // Hanya izinkan PDF/Gambar maks 2MB
    ]);

    // 2. Simpan file ke dalam folder storage/app/public/permits
    $path = $request->file('permit_document')->store('permits', 'public');

    // 3. Simpan path file tersebut ke database
    $ticket->permit_document_path = $path;
    $ticket->save();

    // 4. Kembalikan ke halaman sebelumnya dengan pesan sukses
    return redirect()->back()->with('success', 'Dokumen permit berhasil diupload.');
}

// Di dalam TicketController.php
public function tasks(Request $request) // <-- Tambahkan Request $request
    {
        $today = now()->toDateString();

        $query = Ticket::where('status_permit', 'Release')
                       ->whereNotNull('pic_id')
                       ->whereDate('permit_start', '<=', $today)
                       ->whereDate('permit_end', '>=', $today)
                       ->with(['pic', 'site.sapData']);

        // ▼▼▼ TAMBAHAN: LOGIKA UNTUK SEARCH BAR ▼▼▼
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('site_id', 'like', '%' . $searchTerm . '%')
                  ->orWhere('site_name', 'like', '%' . $searchTerm . '%')
                  ->orWhereHas('pic', function ($picQuery) use ($searchTerm) {
                      $picQuery->where('name', 'like', '%' . $searchTerm . '%');
                  });
            });
        }
        // ▲▲▲ AKHIR DARI TAMBAHAN ▲▲▲

        $tasks = $query->oldest('permit_end')->get();

        return view('tickets.tasks', compact('tasks'));
    }


public function getSiteDetails(Request $request)
    {
        $request->validate(['site_id' => 'required']);
        
        $site = MasterSite::where('site_id', 'like', $request->site_id)->first();

        if ($site) {
            return response()->json($site);
        }

        return response()->json(null, 404);
    }

    // Di dalam TicketController.php

public function getInfo(Ticket $ticket)
{
    // Gunakan ->load() untuk mengambil data relasi (pic, site, dan trackers)
    $ticket->load(['pic', 'site', 'trackers']);

    // Kembalikan data tiket sebagai respon JSON
    return response()->json($ticket);
}

}