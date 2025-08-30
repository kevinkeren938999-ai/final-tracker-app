@extends('layouts.app')

@section('content')

<h1 class="h3 mb-4 text-gray-800">Edit Ticket ID: {{ $ticket->id }}</h1>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Form Edit Tiket</h6>
    </div>
    <div class="card-body">

        {{-- Blok untuk menampilkan error validasi --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Whoops!</strong> Ada beberapa masalah dengan input Anda.<br><br>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('tickets.update', $ticket->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            {{-- PERBAIKAN 1: Tambahkan name="..." pada semua input di sini --}}
            <h5 class="mb-3 text-gray-800">Data Referensi</h5>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Site ID</label>
                        {{-- Tambahkan name="site_id" --}}
                        <input type="text" class="form-control" name="site_id" value="{{ $ticket->site_id }}">
                    </div>
                    <div class="form-group">
                        <label>Site Name</label>
                        {{-- Tambahkan name="site_name" --}}
                        <input type="text" class="form-control" name="site_name" value="{{ $ticket->site_name }}">
                    </div>
                </div>
                <div class="col-md-6">
                     <div class="form-group">
                        <label>TP ID</label>
                        {{-- Tambahkan name="tp_id" --}}
                        <input type="text" class="form-control" name="tp_id" value="{{ $ticket->tp_id }}">
                    </div>
                     <div class="form-group">
                        <label>TP Name</label>
                        {{-- Tambahkan name="tp_name" --}}
                        <input type="text" class="form-control" name="tp_name" value="{{ $ticket->tp_name }}">
                    </div>
                </div>
            </div>
            
            <hr>

            <h5 class="mb-3 text-gray-800">Data yang Dapat Diubah</h5>
            <div class="row">
                <div class="col-md-6">
                    {{-- PERBAIKAN 2: Tambahkan input untuk Request Date --}}
                    <div class="form-group">
                        <label for="request_date">Request Date *</label>
                        <input type="date" class="form-control" id="request_date" name="request_date" value="{{ $ticket->request_date }}" required>
                    </div>

                    <div class="form-group">
    <label for="activity">Activity *</label>
    <select class="form-control" id="activity" name="activity" required>
        <option value="Survey" {{ $ticket->activity == 'Survey' ? 'selected' : '' }}>Survey</option>
        <option value="Installasi" {{ $ticket->activity == 'Installasi' ? 'selected' : '' }}>Installasi</option>
        <option value="Dismantle" {{ $ticket->activity == 'Dismantle' ? 'selected' : '' }}>Dismantle</option>
        <option value="Pernem" {{ $ticket->activity == 'Pernem' ? 'selected' : '' }}>Pernem</option>
        {{-- PERBAIKAN --}}
        <option value="MOS dan INSTALL" {{ $ticket->activity == 'MOS dan INSTALL' ? 'selected' : '' }}>MOS dan INSTALL</option>
        <option value="Lainnya" {{ $ticket->activity == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
    </select>
</div>
                    <div class="form-group">
                        <label for="new_extend">New/Extend *</label>
                         <select class="form-control" id="new_extend" name="new_extend" required>
                            <option value="New" {{ $ticket->new_extend == 'New' ? 'selected' : '' }}>New</option>
                            <option value="Extend" {{ $ticket->new_extend == 'Extend' ? 'selected' : '' }}>Extend</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="pic_id">PIC</label>
                        {{-- Di form edit, kita gunakan Select biasa agar tidak rumit --}}
                        <select class="form-control" id="pic_id" name="pic_id">
                            <option value="">-- Pilih PIC --</option>
                            @foreach ($pics as $pic)
                                <option value="{{ $pic->id }}" {{ $ticket->pic_id == $pic->id ? 'selected' : '' }}>
                                    {{ $pic->name }}
                                </option>
                            @endforeach
                        </select>
                        {{-- Input pic_name untuk konsistensi dengan controller --}}
                        <input type="hidden" name="pic_name" value="{{ $ticket->pic->name ?? '' }}">
                    </div>
                    <div class="form-group">
                        <label for="status_permit">Status Permit *</label>
                        <select class="form-control" id="status_permit" name="status_permit" required>
                            <option value="Waiting" {{ $ticket->status_permit == 'Waiting' ? 'selected' : '' }}>Waiting</option>
                            <option value="Release" {{ $ticket->status_permit == 'Release' ? 'selected' : '' }}>Release</option>
                            <option value="Closed" {{ $ticket->status_permit == 'Closed' ? 'selected' : '' }}>Closed</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="no_permit">No. Permit</label>
                        <input type="text" class="form-control" id="no_permit" name="no_permit" value="{{ old('no_permit', $ticket->no_permit) }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="plan_date">Plan Date</label>
                        <input type="date" class="form-control" id="plan_date" name="plan_date" value="{{ old('plan_date', $ticket->plan_date) }}">
                    </div>
                    <div class="form-group">
                        <label for="release_date">Release Date</label>
                        <input type="date" class="form-control" id="release_date" name="release_date" value="{{ old('release_date', $ticket->release_date) }}">
                    </div>
                     <div class="form-group">
                        <label for="permit_start">Permit Start</label>
                        <input type="date" class="form-control" id="permit_start" name="permit_start" value="{{ old('permit_start', $ticket->permit_start) }}">
                    </div>
                     <div class="form-group">
                        <label for="permit_end">Permit End</label>
                        <input type="date" class="form-control" id="permit_end" name="permit_end" value="{{ old('permit_end', $ticket->permit_end) }}">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                     <div class="form-group">
                        <label for="remarks">Remarks</label>
                        <textarea class="form-control" id="remarks" name="remarks" rows="4">{{ old('remarks', $ticket->remarks) }}</textarea>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Update Tiket</button>
            <a href="http://127.0.0.1:8000/tickets" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection