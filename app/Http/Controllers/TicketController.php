<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Pic;
use Illuminate\Http\Request;
use App\Exports\TicketsExport;
use Maatwebsite\Excel\Facades\Excel;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $query = Ticket::with('pic')->latest();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('site_id', 'like', "%{$search}%")
                  ->orWhere('site_name', 'like', "%{$search}%")
                  ->orWhereHas('pic', function($picQuery) use ($search) {
                      $picQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $tickets = $query->paginate(15);
        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        $pics = Pic::orderBy('name')->get();
        return view('tickets.create', compact('pics'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'site_id' => 'required|string|max:255',
            'tp_id' => 'required|string|max:255',
            'site_name' => 'required|string|max:255',
            'tp_name' => 'required|string|max:255',
            'activity' => 'required|string',
            'new_extend' => 'required|string',
            'request_date' => 'required|date',
            'status_permit' => 'required|string',
            'pic_id' => 'nullable|exists:pics,id', // Validasi untuk pic_id
            'permit_end' => 'nullable|date|after_or_equal:permit_start',
        ]);

        // Menggunakan request->all() sudah cukup karena model akan melindunginya
        Ticket::create($request->all());

        return redirect()->route('tickets.index')->with('success', 'Tiket baru berhasil dibuat.');
    }

    public function edit(Ticket $ticket)
    {
        $pics = Pic::orderBy('name')->get();
        return view('tickets.edit', compact('ticket', 'pics'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        $request->validate([
            'activity' => 'required|string',
            'new_extend' => 'required|string',
            'status_permit' => 'required|string',
            'pic_id' => 'nullable|exists:pics,id', // Validasi untuk pic_id
            'permit_end' => 'nullable|date|after_or_equal:permit_start',
        ]);
        
        // Langsung update dengan semua data dari request
        $ticket->update($request->all());

        return redirect()->route('tickets.index')->with('success', 'Tiket berhasil diperbarui.');
    }

    public function destroy(Ticket $ticket)
    {
        $ticket->delete();
        return redirect()->route('tickets.index')->with('success', 'Tiket berhasil dihapus.');
    }

    public function waitingTickets()
    {
        $tickets = Ticket::with('pic')->where('status_permit', 'Waiting')->latest()->get();
        return view('tickets.tickets-waiting', compact('tickets'));
    }
    
    public function export()
    {
        return Excel::download(new TicketsExport, 'report_update_' . date('Y-m-d') . '.xlsx');
    }
}
