<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Surat Izin Masuk</title>
    <style>
        /* CSS sederhana agar terlihat rapi. Bisa Anda kembangkan. */
        body { font-family: sans-serif; font-size: 12px; }
        .container { width: 95%; margin: 0 auto; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h3 { margin: 0; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        th, td { border: 1px solid #ddd; padding: 6px; text-align: left; }
        th { background-color: #f2f2f2; }
        .no-border td { border: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            {{-- Anda bisa letakkan logo di sini --}}
            <h3>Surat Izin Masuk (SIM)</h3>
            <p>PT TOWER BERSAMA GROUP</p>
        </div>

        <p>Dengan ini memberikan izin masuk kepada:</p>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>No. Kartu Identitas</th>
                    <th>Subcontractor</th>
                </tr>
            </thead>
            <tbody>
                {{-- Data PIC Utama --}}
                <tr>
                    <td>1</td>
                    <td>{{ $primary_pic->name ?? '' }}</td>
                    <td>{{ $primary_pic->pic_id_number ?? '' }}</td>
                    <td>{{ $ticket->subcont ?? '' }}</td>
                </tr>
                {{-- Data PIC Partner (hanya jika ada) --}}
                @if($partner_pic)
                <tr>
                    <td>2</td>
                    <td>{{ $partner_pic->name ?? '' }}</td>
                    <td>{{ $partner_pic->pic_id_number ?? '' }}</td>
                    <td>{{ $ticket->subcont ?? '' }}</td>
                </tr>
                @endif
            </tbody>
        </table>

        <table class="no-border">
            <tr>
                <td width="30%"><strong>Detail Pekerjaan</strong></td>
                <td>: {{ $ticket->activity ?? '' }}</td>
            </tr>
            <tr>
                <td><strong>Masa Berlaku</strong></td>
                <td>: {{ \Carbon\Carbon::parse($ticket->permit_start)->format('d F Y') }} s/d {{ \Carbon\Carbon::parse($ticket->permit_end)->format('d F Y') }}</td>
            </tr>
             <tr>
                <td><strong>Informasi Site</strong></td>
                <td>: {{ $ticket->site_id }} / {{ $ticket->site_name }}</td>
            </tr>
        </table>

        <p>Dengan dikeluarkannya Surat Izin Masuk (SIM) ini, maka nama-nama yang tercantum di atas wajib untuk mematuhi segala ketentuan yang berlaku.</p>

        <div style="margin-top: 50px; width: 30%; float: right; text-align: center;">
            <p>Disetujui oleh,</p>
            <br><br><br>
            <p>(______________________)</p>
        </div>
    </div>
</body>
</html>