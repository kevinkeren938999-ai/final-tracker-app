@extends('layouts.app')

@section('content')

<h1 class="h3 mb-2 text-gray-800">Daftar PIC</h1>
<p class="mb-4">Berikut adalah daftar semua PIC yang tercatat di dalam sistem.</p>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Data PIC</h6>
        {{-- PERBAIKAN: Menghapus komentar dari route --}}
        <a href="{{ route('pics.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i class="fas fa-plus fa-sm text-white-50"></i> Tambah PIC</a>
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
            <form action="{{ route('pics.index') }}" method="GET">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Cari berdasarkan Nama, No. HP, atau No. KTP..." value="{{ request('search') }}">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="submit">
                            <i class="fas fa-search fa-sm"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Nomor HP</th>
                        <th>Nomor KTP</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pics as $pic)
                        <tr style="vertical-align: middle;">
                            <td>{{ $pic->id }}</td>
                            <td><b>{{ $pic->name }}</b></td>
                            <td>{{ $pic->phone_number ?? 'N/A' }}</td>
                            <td>{{ $pic->pic_id_number ?? 'N/A' }}</td>
                            <td>
                                {{-- PERBAIKAN: Menghapus komentar dari route --}}
                                <a href="{{ route('pics.edit', $pic->id) }}" class="btn btn-sm btn-warning" data-toggle="tooltip" title="Edit PIC">
                                    <i class="fas fa-edit"></i>
                                </a>
                                {{-- PERBAIKAN: Menghapus komentar dari route --}}
                                <form action="{{ route('pics.destroy', $pic->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')" data-toggle="tooltip" title="Hapus PIC">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                <div class="my-4">
                                    <i class="fas fa-user-slash fa-3x text-gray-400"></i>
                                    <p class="mt-3">Data PIC tidak ditemukan.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-3">
             {{ $pics->appends(['search' => request('search')])->links() }}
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
@endpush