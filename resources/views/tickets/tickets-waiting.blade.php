@extends('layouts.app')

@section('content')
    <h1 class="mb-4">Daftar Ticket (Status: Waiting)</h1>
    
    <div class="table-responsive">
        <table class="table table-striped table-hover table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Request Date</th>
                    <th>Site ID</th>
                    <th>Site Name</th>
                    <th>Activity</th>
                    <th>Plan Date</th>
                    <th>Release Date</th>
                    <th>Permit Start</th>
                    <th>Permit End</th>
                    <th>PIC</th>
                    <th>No Permit</th>
                    <th>Status Permit</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tickets as $ticket)
                    <tr>
                        <td>{{ $ticket->request_date ? \Carbon\Carbon::parse($ticket->request_date)->format('d M Y') : '' }}</td>
                        <td>{{ $ticket->site_id }}</td>
                        <td>{{ $ticket->site_name }}</td>
                        <td>{{ $ticket->activity }}</td>
                        <td>{{ $ticket->plan_date ? \Carbon\Carbon::parse($ticket->plan_date)->format('d M Y') : '' }}</td>
                        <td>{{ $ticket->release_date ? \Carbon\Carbon::parse($ticket->release_date)->format('d M Y') : '' }}</td>
                        <td>{{ $ticket->permit_start ? \Carbon\Carbon::parse($ticket->permit_start)->format('d M Y') : '' }}</td>
                        <td>{{ $ticket->permit_end ? \Carbon\Carbon::parse($ticket->permit_end)->format('d M Y') : '' }}</td>
                        <td>{{ $ticket->pic->name ?? 'N/A' }}</td>
                        <td>{{ $ticket->no_permit }}</td>
                        <td>
                            <span class="badge bg-warning text-dark">{{ $ticket->status_permit }}</span>
                        </td>
                        <td>
                            <a href="{{ route('tickets.edit', $ticket->id) }}" class="btn btn-sm btn-warning">Update Status</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        {{-- DIUBAH: colspan disesuaikan menjadi 12 --}}
                        <td colspan="12" class="text-center">
                            <div class="alert alert-success mt-3" role="alert">
                                <strong>Kerja bagus!</strong> Tidak ada tiket yang berstatus "Waiting".
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection