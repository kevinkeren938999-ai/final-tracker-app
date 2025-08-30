@extends('layouts.app')

@section('content')
    {{-- Menampilkan notifikasi sukses --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Daftar PIC</h2>
        <a href="{{ route('pics.create') }}" class="btn btn-primary">Tambah PIC Baru</a>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Nama PIC</th>
                        <th scope="col" style="width: 15%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pics as $pic)
                        <tr>
                            <th scope="row">{{ $loop->iteration }}</th>
                            <td>{{ $pic->name }}</td>
                            <td>
                                <a href="{{ route('pics.edit', $pic->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('pics.destroy', $pic->id) }}" method="POST" onsubmit="return confirm('Anda yakin ingin menghapus PIC ini?');" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Belum ada data PIC.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
