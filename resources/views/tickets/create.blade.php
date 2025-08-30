@extends('layouts.app')

@section('content')

<h1 class="h3 mb-4 text-gray-800">Buat Tiket Baru</h1>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Form Input Tiket</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('tickets.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="site_id">Site ID *</label>
                        <input type="text" class="form-control" id="site_id" name="site_id" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="tp_id">TP ID</label>
                        <input type="text" class="form-control" id="tp_id" name="tp_id">
                    </div>
                    <div class="form-group">
                        <label for="site_name">Site Name</label>
                        <input type="text" class="form-control" id="site_name" name="site_name">
                    </div>
                     <div class="form-group">
                        <label for="tp_name">TP Name</label>
                        <input type="text" class="form-control" id="tp_name" name="tp_name">
                    </div>
                     {{-- ▼▼▼ PASTIKAN STRUKTUR ANDA SEPERTI INI ▼▼▼ --}}

{{-- SATU DIV class="row" sebagai pembungkus utama --}}
<div id="sap-suggestions-container" class="mb-3">    
    <h5 class="mb-3" style="color: #6c757d;"><i class="fas fa-info-circle"></i> Informasi & Saran dari SAP</h5>
    
    {{-- TIGA DIV class="col-md-4" di dalamnya --}}
    <div class="col-md-4">
        <div class="form-group">
            <label for="no_sap">No. SAP (Saran)</label>
            <input type="text" id="no_sap" class="form-control" readonly>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label for="sap_pic">SAP PIC (Saran)</label>
            <input type="text" id="sap_pic" class="form-control" readonly>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label for="sap_end_date">SAP End Date (Saran)</label>
            <input type="text" id="sap_end_date" class="form-control" readonly>
        </div>
    </div>

</div>
{{-- ▲▲▲ AKHIR DARI BLOK KODE ▲▲▲ --}}
                    <div class="form-group">
    <label for="activity">Activity *</label>
    <select class="form-control" id="activity" name="activity" required>
        <option value="">-- Pilih Aktivitas --</option>
        <option value="Survey">Survey</option>
        <option value="Installasi">Installasi</option>
        <option value="Dismantle">Dismantle</option>
        <option value="Pernem">Pernem</option>
        <option value="MOS dan INSTALL">MOS dan INSTALL</option> {{-- PERBAIKAN --}}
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
                        <label for="pic_name">PIC</label>
                        <input type="text" class="form-control" id="pic_name" name="pic_name">
                        <input type="hidden" id="pic_id" name="pic_id">
                    </div>
                </div>
                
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
            {{-- Tombol ini awalnya tersembunyi --}}
            <button type="button" id="btn-generate-sim" class="btn btn-info" style="display:none;">Buat Draf SIM</button>
            <button type="submit" class="btn btn-primary">Simpan Tiket</button>
            <a href="{{ route('tickets.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
{{-- Letakkan di paling bawah file create.blade.php, sebelum @endsection --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Ambil elemen-elemen form yang kita butuhkan
        const siteIdInput = document.getElementById('site_id');
        const sapPicInput = document.getElementById('sap_pic');
        const noSapInput = document.getElementById('no_sap');

        // Tambahkan event listener ke kolom Site ID, yang akan aktif saat pengguna selesai mengisi
        siteIdInput.addEventListener('blur', function() {
            const siteId = this.value;

            // Jika kolom Site ID tidak kosong
            if (siteId) {
                // Lakukan panggilan ke API yang sudah kita buat
                fetch(`{{ route('tickets.checkSapData') }}?site_id=${siteId}`)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Data tidak ditemukan');
                        }
                        return response.json();
                    })
                    .then(data => {
                        // Jika data diterima, isi kolom read-only
                        if (data) {
                            sapPicInput.value = data.sap_pic;
                            noSapInput.value = data.no_sap;
                        }
                    })
                    .catch(error => {
                        // Jika terjadi error atau data tidak ditemukan, kosongkan kolom
                        console.error('Error:', error);
                        sapPicInput.value = '';
                        noSapInput.value = '';
                    });
            } else {
                // Jika kolom Site ID dikosongkan, kosongkan juga kolom saran
                sapPicInput.value = '';
                noSapInput.value = '';
            }
        });
    });
</script>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // -- Ambil semua elemen form yang kita butuhkan --
        const siteIdInput = document.getElementById('site_id');
        const siteNameInput = document.getElementById('site_name');
        const tpIdInput = document.getElementById('tp_id');
        const tpNameInput = document.getElementById('tp_name');
        const suggestionsContainer = document.getElementById('sap-suggestions-container');

        // -- Tambahkan satu event listener utama --
        siteIdInput.addEventListener('blur', function() {
            const siteId = this.value;

            // Selalu kosongkan semua field target setiap kali ada pengecekan baru
            siteNameInput.value = '';
            tpIdInput.value = '';
            tpNameInput.value = '';
            suggestionsContainer.innerHTML = '';

            if (siteId) {
                // === TUGAS 1: AMBIL DATA SAP ===
                fetch(`{{ route('tickets.checkSapData') }}?site_id=${siteId}`)
                    .then(response => response.ok ? response.json() : null)
                    .then(data => {
                        if (data && data.length > 0) {
                            let htmlContent = '<h5 class="mb-3" style="color: #6c757d;"><i class="fas fa-info-circle"></i> Ditemukan ' + data.length + ' Informasi SAP</h5>';
                            data.forEach(suggestion => {
                                let fileStatusHtml = (suggestion.sap_document_path)
                                    ? `<span class="badge bg-success">SAP Ready</span> <a href="{{ asset('storage') }}/${suggestion.sap_document_path}" target="_blank" class="ms-2">Lihat File</a>`
                                    : `<span class="badge bg-warning text-dark">SAP File Not Found</span>`;
                                
                                htmlContent += `
                                    <div class="card mb-2"><div class="card-body p-3">
                                        <p class="mb-1"><strong>No. SAP:</strong> ${suggestion.no_sap}</p>
                                        <p class="mb-1"><strong>PIC SAP:</strong> ${suggestion.sap_pic}</p>
                                        <p class="mb-0"><strong>Status:</strong> ${fileStatusHtml}</p>
                                    </div></div>`;
                            });
                            suggestionsContainer.innerHTML = htmlContent;
                        }
                    })
                    .catch(error => console.error('Error fetching SAP data:', error));

                // === TUGAS 2: AMBIL DETAIL SITE (UNTUK AUTOFILL) ===
                fetch(`{{ route('tickets.getSiteDetails') }}?site_id=${siteId}`)
                    .then(response => response.ok ? response.json() : null)
                    .then(data => {
                        if (data) {
                            siteNameInput.value = data.site_name || '';
                            tpIdInput.value = data.tp_id || '';
                            tpNameInput.value = data.tp_name || '';
                        }
                    })
                    .catch(error => console.error('Error fetching site details:', error));
            }
        });
    });

    
// PERBAIKAN: Seluruh kode JavaScript sekarang ada di dalam $(document).ready()
$(document).ready(function() {

    // --- AUTOFILL UNTUK SITE ---
    $('#site_id').on('keyup', function() {
        const searchTerm = $(this).val();
        if (searchTerm.length < 3) {
            $('#tp_id, #site_name, #tp_name, #pic_name, #pic_id').val('');
            return;
        }

        $.ajax({
            url: "{{ route('api.sites.details') }}",
            type: 'GET',
            data: { 'search_by': 'site_id', 'search_term': searchTerm },
            success: function(response) {
                if (response.success) {
                    const data = response.data;
                    $('#tp_id').val(data.tp_id);
                    $('#site_name').val(data.site_name);
                    $('#tp_name').val(data.tp_name);
                    $('#pic_name').val(data.pic_name);
                    $('#pic_id').val(data.pic_id);
                }
            }
        });
    });

    // --- AUTOCOMPLETE UNTUK PIC ---
    $("#pic_name").autocomplete({
        source: function(request, response) {
            $.ajax({
                url: "{{ route('api.search.pics') }}",
                dataType: "json",
                data: { term: request.term },
                success: function(data) {
                    response(data);
                }
            });
        },
        minLength: 2,
        select: function(event, ui) {
            $("#pic_id").val(ui.item.id);
        },
        change: function(event, ui) {
            if (!ui.item) {
                $("#pic_id").val('');
            }
        }
    });

}); // <-- Penutup untuk $(document).ready()
</script>
@push('scripts')
{{-- Letakkan di paling bawah file create.blade.php, sebelum @endsection --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const siteIdInput = document.getElementById('site_id');
        const suggestionsContainer = document.getElementById('sap-suggestions-container');

        siteIdInput.addEventListener('blur', function() {
            const siteId = this.value;

            // Selalu kosongkan kontainer setiap kali ada pengecekan baru
            suggestionsContainer.innerHTML = '';

            if (siteId) {
                fetch(`{{ route('tickets.checkSapData') }}?site_id=${siteId}`)
                    .then(response => {
                        if (!response.ok) { return null; }
                        return response.json();
                    })
                    .then(data => {
                        // Jika API mengembalikan data (yang sekarang berupa array)
                        if (data && data.length > 0) {
                            let htmlContent = '<h5 class="mb-3" style="color: #6c757d;"><i class="fas fa-info-circle"></i> Ditemukan ' + data.length + ' Informasi SAP</h5>';

                            // Loop melalui setiap data SAP yang ditemukan
                            data.forEach(suggestion => {
                                // Cek status file PDF SAP
                                let fileStatusHtml = '';
                                if (suggestion.sap_document_path) {
                                    const fileUrl = `{{ asset('storage') }}/${suggestion.sap_document_path}`;
                                    fileStatusHtml = `<span class="badge bg-success">SAP Ready</span> <a href="${fileUrl}" target="_blank" class="ms-2">Lihat File</a>`;
                                } else {
                                    fileStatusHtml = `<span class="badge bg-warning text-dark">SAP File Not Found</span>`;
                                }

                                // Buat kartu HTML untuk setiap saran
                                htmlContent += `
                                    <div class="card mb-2">
                                        <div class="card-body p-3">
                                            <p class="mb-1"><strong>No. SAP:</strong> ${suggestion.no_sap}</p>
                                            <p class="mb-1"><strong>PIC SAP:</strong> ${suggestion.sap_pic}</p>
                                            <p class="mb-0"><strong>Status:</strong> ${fileStatusHtml}</p>
                                        </div>
                                    </div>
                                `;
                            });
                            // Masukkan semua kartu HTML yang sudah dibuat ke dalam kontainer
                            suggestionsContainer.innerHTML = htmlContent;
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        suggestionsContainer.innerHTML = '';
                    });
            }
        });
    });
</script>
@endpush
@endpush