@extends('layouts.app')

@section('content')

<h1 class="h3 mb-2 text-gray-800">Daftar Semua Tiket</h1>
<p class="mb-4">Berikut adalah daftar semua tiket yang tercatat di dalam sistem. Gunakan kotak pencarian untuk memfilter data.</p>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Data Tiket</h6>
        <div>
            <a href="{{ route('tickets.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i class="fas fa-plus fa-sm text-white-50"></i> Tambah Tiket</a>
            <a href="{{ route('tickets.export') }}" class="d-none d-sm-inline-block btn btn-sm btn-success shadow-sm"><i class="fas fa-download fa-sm text-white-50"></i> Export Excel</a>
        </div>
    </div>
    <div class="card-body">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="mb-4">
            <form action="{{ route('tickets.index') }}" method="GET">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Cari berdasarkan Site ID, Site Name, PIC..." value="{{ request('search') }}">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="submit">
                            <i class="fas fa-search fa-sm"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>


        <div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th style="width: 10%;">Request Date</th>
                <th>Site ID</th>
                <th>Site Name</th>
                <th>TP Name</th> {{-- <-- PERUBAHAN DI SINI --}}
                <th>Activity</th>
                <th>No Permit</th>
                <th>Permit Status</th>
                <th style="width: 10%;">Permit Start</th>
                <th style="width: 10%;">Permit End</th>
                <th>PIC</th>
                <th style="width: 15%;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($tickets as $ticket)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($ticket->request_date)->format('d M Y') }}</td>
                    <td>{{ $ticket->site_id }}</td>
                    <td>{{ $ticket->site_name }}</td>
                    <td>{{ $ticket->tp_name }}</td> {{-- <-- PERUBAHAN DI SINI --}}
                    <td>{{ $ticket->activity }}</td>
                    <td>{{ $ticket->no_permit }}</td>
                    <td>{{ $ticket->status_permit }}</td>
                    <td>{{ \Carbon\Carbon::parse($ticket->permit_start)->format('d M Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($ticket->permit_end)->format('d M Y') }}</td>
                    <td>{{ $ticket->pic->name ?? 'N/A' }}</td>
                    <td>
    {{-- Tombol Info --}}
    <button type="button" class="btn btn-lg btn-secondary view-info-btn" 
            data-toggle="modal" 
            data-target="#ticketInfoModal" 
            data-ticket-id="{{ $ticket->id }}">
        <i class="fas fa-eye"></i>
    </button>

    {{-- Tombol Edit (HANYA SATU) --}}
    <a href="{{ route('tickets.edit', $ticket->id) }}" class="btn btn-lg btn-warning" title="Edit">
        <i class="fas fa-edit"></i>
    </a>

    {{-- Tombol Cetak SIM --}}
    @if ($ticket->site && $ticket->site->sim_type)
        @php $type = $ticket->site->sim_type; @endphp
        @if ($type == 'pst')
            <a href="{{ route('tickets.generatePstExcel', $ticket->id) }}" target="_blank" class="btn btn-lg btn-success" title="Export Laporan Excel">
                <i class="fas fa-file-excel"></i>
            </a>
        @else
            <a href="{{ route('tickets.generateSim', $ticket->id) }}" target="_blank" class="btn btn-lg btn-info" title="Cetak SIM PDF">
                <i class="fas fa-file-pdf"></i>
            </a>
        @endif
    @endif

    {{-- Tombol Hapus --}}
    <form action="{{ route('tickets.destroy', $ticket->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus tiket ini?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-lg btn-danger" title="Hapus">
            <i class="fas fa-trash"></i>
        </button>
    </form>
</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">Data tiket tidak ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Link Paginasi --}}
<div class="d-flex justify-content-center">
    {{ $tickets->appends(request()->input())->links() }}
</div>
        <div class="mt-3">
            {{ $tickets->appends(['search' => request('search')])->links() }}
        </div>
    </div>
</div>

{{-- Letakkan ini di bagian bawah file index.blade.php --}}

<div class="modal fade" id="ticketInfoModal" tabindex="-1" aria-labelledby="ticketInfoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="ticketInfoModalLabel">Detail Tiket</h5>
                <button type="button" class="btn btn-sm btn-secondary view-info-btn" 
        data-toggle="modal" 
        data-target="#ticketInfoModal" 
        data-ticket-id="{{ $ticket->id }}">
    <i class="fas fa-eye"></i> Info
</button>
            </div>
            <div class="modal-body">
                {{-- Konten detail tiket akan dimuat di sini oleh JavaScript --}}
                <div id="modal-content-placeholder">
                    <p class="text-center">Memuat data...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
$(function () {
  $('[data-toggle="tooltip"]').tooltip()
}) 
</script>
@push('scripts') {{-- Jika Anda punya section 'scripts' di layout --}}
{{-- GANTI SELURUH BLOK <script> ANDA DENGAN INI --}}
<script>
$(document).ready(function() {
    // Event ini akan berjalan saat modal akan ditampilkan
    $('#ticketInfoModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget); // Tombol yang memicu modal
        var ticketId = button.data('ticket-id'); // Ambil ID tiket dari atribut data-ticket-id
        var modalBody = $(this).find('#modal-content-placeholder');

        // Tampilkan pesan loading
        modalBody.html('<p class="text-center">Memuat data...</p>');

        // Lakukan panggilan AJAX untuk mengambil detail tiket
        $.ajax({
            url: '/tickets/info/' + ticketId,
            method: 'GET',
            success: function(data) {
                // Jika sukses, bangun konten HTML
                let trackersHtml = '';
                if (data.trackers && data.trackers.length > 0) {
                    data.trackers.forEach(function(tracker) {
                        trackersHtml += `<li>${new Date(tracker.created_at).toLocaleString('id-ID')}: <strong>${tracker.status}</strong> - ${tracker.remarks || ''}</li>`;
                    });
                } else {
                    trackersHtml = '<li>Belum ada riwayat tracker.</li>';
                }

                const ticketHtml = `
                    <h4>${data.site_id} - ${data.site_name}</h4>
                    <hr>
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>PIC:</strong> ${data.pic ? data.pic.name : 'N/A'}</p>
                            <p><strong>No. Permit:</strong> ${data.no_permit || '-'}</p>
                            <p><strong>Aktivitas:</strong> ${data.activity}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Request Date:</strong> ${new Date(data.request_date).toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric' })}</p>
                            <p><strong>Permit Start:</strong> ${new Date(data.permit_start).toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric' })}</p>
                            <p><strong>Permit End:</strong> ${new Date(data.permit_end).toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric' })}</p>
                        </div>
                    </div>
                    <hr>
                    <h5>Riwayat Tracker</h5>
                    <ul>${trackersHtml}</ul>
                `;
                
                // Masukkan HTML ke dalam modal
                modalBody.html(ticketHtml);
            },
            error: function() {
                modalBody.html('<p class="text-center text-danger">Gagal memuat data.</p>');
            }
        });
    });
});
</script>
@endpush {{-- Tutup section 'scripts' --}}
