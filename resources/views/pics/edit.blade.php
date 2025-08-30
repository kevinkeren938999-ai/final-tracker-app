@extends('layouts.app')

@section('content')
    <h1 class="mb-4">Edit Data PIC</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Oops! Ada yang salah:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pics.update', $pic->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="name" class="form-label">Nama PIC</label>
        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $pic->name) }}" required>
    </div>

    <div class="mb-3">
        <label for="phone_number" class="form-label">Nomor Telepon (HP)</label>
        <input type="text" class="form-control" id="phone_number" name="phone_number" value="{{ old('phone_number', $pic->phone_number) }}">
    </div>

    <div class="mb-3">
        <label for="pic_id_number" class="form-label">Nomor ID PIC</label>
        <input type="text" class="form-control" id="pic_id_number" name="pic_id_number" value="{{ old('pic_id_number', $pic->pic_id_number) }}">
    </div>

    {{-- INI ADALAH BAGIAN YANG BARU ANDA TAMBAHKAN --}}
    <div class="mb-3">
        <label for="partner_id" class="form-label">Pilih Partner (Jika Ada)</label>
        <select class="form-control" id="partner_id" name="partner_id">
            <option value="">-- Tidak Ada Partner --</option>
            @foreach($all_pics as $partner)
                <option value="{{ $partner->id }}" {{ $pic->partner_id == $partner->id ? 'selected' : '' }}>
                    {{ $partner->name }}
                </option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-success">Update PIC</button>
    <a href="{{ route('pics.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection