@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Task - Permit Aktif</h3>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <div class="row mb-3">
    <div class="col-md-6">
        <form action="{{ route('tasks.index') }}" method="GET">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Cari Site ID, Site Name, atau PIC..." value="{{ request('search') }}">
                <button class="btn btn-primary" type="submit">Cari</button>
                <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>
{{-- ▲▲▲ AKHIR DARI FORM SEARCH BAR ▲▲▲ --}}

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Site ID</th>
                            <th>PIC Ditugaskan</th>
                            <th>No Permit</th>
                            <th>Permit Berakhir</th>
                            <th>Status SAP</th>
                            <th style="width: 30%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tasks as $task)
                            <tr>
                                <td>
                                    <strong>{{ $task->site_id }}</strong><br>
                                    <small>{{ $task->site_name }}</small>
                                </td>
                                <td>{{ $task->pic->name ?? 'N/A' }}</td>
                                <td><strong>{{ $task->no_permit }}</strong><br>
                                <td>{{ \Carbon\Carbon::parse($task->permit_end)->format('d M Y') }}</td>
                                <td>
                                    {{-- LOGIKA UNTUK MENAMPILKAN STATUS SAP --}}
                                    @if ($task->site && $task->site->sapData)
                                        @php
                                            $sapData = $task->site->sapData;
                                            $daysRemaining = now()->diffInDays(\Carbon\Carbon::parse($sapData->active_until), false);
                                        @endphp
                                        <span class="badge bg-success">SAP Ready</span>
                                        <br>
                                        <small>
                                            <a href="{{ asset('storage/' . $sapData->sap_document_path) }}" target="_blank">Lihat PDF SAP</a>
                                        </small>
                                        <br>
                                        @if ($daysRemaining >= 0)
                                            <small class="text-muted">Valid until: {{ $daysRemaining }} hari lagi</small>
                                        @else
                                            <small class="text-danger">Expired</small>
                                        @endif
                                    @else
                                        <span class="badge bg-secondary">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    {{-- LOGIKA UNTUK UPLOAD PERMIT & KIRIM WA (PINDAH KE SINI) --}}
                                    @if ($task->permit_document_path)
                                        {{-- JIKA DOKUMEN PERMIT SUDAH DIUPLOAD --}}
                                        @php
                                            $phoneNumber = '62' . substr($task->pic->phone_number, 1);
                                            $documentUrl = asset('storage/' . $task->permit_document_path);
                                            $message = "Yth. " . $task->pic->name . ",\nPermit untuk Site ID: *" . $task->site_id . "* telah terbit.\n\nLink Dokumen:\n" . $documentUrl;
                                            $waLink = 'https://wa.me/' . $phoneNumber . '?text=' . urlencode($message);
                                        @endphp
                                        <a href="{{ $waLink }}" target="_blank" class="btn btn-sm btn-success">
                                            <i class="fab fa-whatsapp"></i> Kirim ke WA
                                        </a>
                                    @else
                                        {{-- JIKA DOKUMEN PERMIT BELUM DIUPLOAD --}}
                                        <form action="{{ route('tickets.uploadPermit', $task->id) }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <div class="input-group">
                                                <input type="file" name="permit_document" class="form-control form-control-sm" required>
                                                <button class="btn btn-primary btn-sm" type="submit">Upload Permit</button>
                                            </div>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">Tidak ada permit aktif yang berstatus "Release" saat ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection