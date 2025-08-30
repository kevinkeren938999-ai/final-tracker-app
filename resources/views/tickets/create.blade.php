@extends('layouts.app')

@section('content')

<!-- Page Heading -->
<h1 class="h3 mb-4 text-gray-800">Buat Tiket Baru</h1>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Form Input Tiket</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('tickets.store') }}" method="POST">
            @csrf
            <div class="row">
                <!-- Kolom Kiri -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="site_id">Site ID *</label>
                        <input type="text" class="form-control" id="site_id" name="site_id" value="{{ old('site_id') }}" required>
                    </div>
                    <div class="form-group">
                        <label for="tp_id">TP ID</label>
                        <input type="text" class="form-control bg-light" id="tp_id" name="tp_id" readonly>
                    </div>
                    <div class="form-group">
                        <label for="site_name">Site Name</label>
                        <input type="text" class="form-control bg-light" id="site_name" name="site_name" readonly>
                    </div>
                     <div class="form-group">
                        <label for="tp_name">TP Name</label>
                        <input type="text" class="form-control bg-light" id="tp_name" name="tp_name" readonly>
                    </div>
                    <div class="form-group">
                        <label for="activity">Activity *</label>
                        <select class="form-control" id="activity" name="activity" required>
                            <option value="">-- Pilih Aktivitas --</option>
                            <option value="Survey">Survey</option>
                            <option value="Installasi">Installasi</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="new_extend">New/Extend *</label>
                         <select class="form-control" id="new_extend" name="new_extend" required>
                            <option value="">-- Pilih Tipe --</option>
                            <option value="New">New</option>
                            <option value="Extend">Extend</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="pic_id">PIC</label>
                        <select class="form-control" id="pic_id" name="pic_id">
                            <option value="">-- Pilih PIC --</option>
                            @foreach ($pics as $pic)
                                <option value="{{ $pic->id }}">{{ $pic->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <!-- Kolom Kanan -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="request_date">Request Date *</label>
                        <input type="date" class="form-control" id="request_date" name="request_date" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="form-group">
                        <label for="plan_date">Plan Date</label>
                        <input type="date" class="form-control" id="plan_date" name="plan_date">
                    </div>
                    <div class="form-group">
                        <label for="release_date">Release Date</label>
                        <input type="date" class="form-control" id="release_date" name="release_date">
                    </div>
                     <div class="form-group">
                        <label for="permit_start">Permit Start</label>
                        <input type="date" class="form-control" id="permit_start" name="permit_start">
                    </div>
                     <div class="form-group">
                        <label for="permit_end">Permit End</label>
                        <input type="date" class="form-control" id="permit_end" name="permit_end">
                    </div>
                    <div class="form-group">
                        <label for="no_permit">No. Permit</label>
                        <input type="text" class="form-control" id="no_permit" name="no_permit">
                    </div>
                    <div class="form-group">
                        <label for="status_permit">Status Permit *</label>
                        <select class="form-control" id="status_permit" name="status_permit" required>
                            <option value="Waiting">Waiting</option>
                            <option value="Release">Release</option>
                            <option value="Closed">Closed</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="remarks">Remarks</label>
                        <textarea class="form-control" id="remarks" name="remarks" rows="3"></textarea>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Tiket</button>
            <a href="{{ route('tickets.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
