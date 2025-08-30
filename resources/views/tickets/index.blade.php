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
         {{-- Pesan Sukses --}}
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
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Request Date</th>
                        <th>Site ID</th>
                        <th>Site Name</th>
                        <th>Activity</th>
                        <th>Plan Date</th>
                        <th>PIC</th>
                        <th>Status Permit</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tickets as $ticket)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($ticket->request_date)->format('d/m/y') }}</td>
                            <td>{{ $ticket->site_id }}</td>
                            <td>{{ $ticket->site_name }}</td>
                            <td>{{ $ticket->activity }}</td>
                            <td>{{ $ticket->plan_date ? \Carbon\Carbon::parse($ticket->plan_date)->format('d/m/y') : '' }}</td>
                            <td>{{ $ticket->pic->name ?? 'N/A' }}</td>
                            <td>
                                @if ($ticket->status_permit == 'Waiting')
                                    <span class="badge badge-warning">{{ $ticket->status_permit }}</span>
                                @elseif ($ticket->status_permit == 'Release')
                                    <span class="badge badge-success">{{ $ticket->status_permit }}</span>
                                @else
                                    <span class="badge badge-secondary">{{ $ticket->status_permit }}</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('tickets.edit', $ticket->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('tickets.destroy', $ticket->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">Data tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">
             {{-- Tambahkan appends agar query search tidak hilang saat pindah halaman --}}
             {{ $tickets->appends(['search' => request('search')])->links() }}
        </div>
    </div>
</div>

@endsection