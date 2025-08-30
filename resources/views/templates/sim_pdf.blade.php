<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Surat Izin Masuk - {{ $ticket->site_id }}</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 12px; line-height: 1.6; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h3 { margin: 0; }
        .content { margin-top: 30px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        td { padding: 5px; }
        .label { width: 150px; font-weight: bold; }
        .footer { margin-top: 50px; }
    </style>
</head>
<body>

    <div class="header">
        <h3><u>SURAT IZIN MASUK (SIM)</u></h3>
        {{-- Anda bisa menambahkan Nomor Surat di sini jika ada --}}
    </div>

    <div class="content">
        <p>Dengan hormat,</p>
        <p>Dengan ini kami mengajukan permohonan izin masuk ke area site untuk melakukan pekerjaan sesuai dengan detail berikut:</p>

        <table>
            <tr>
                <td class="label">Nama Teknisi</td>
                <td>: {{ $pic->name }}</td>
            </tr>
            <tr>
                <td class="label">No. KTP</td>
                <td>: {{ $pic->pic_id_number ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td class="label">Site ID</td>
                <td>: {{ $ticket->site_id }}</td>
            </tr>
            <tr>
                <td class="label">Nama Site</td>
                <td>: {{ $ticket->site_name }}</td>
            </tr>
            <tr>
                <td class="label">TP Name</td>
                <td>: {{ $ticket->tp_name }}</td>
            </tr>
            <tr>
                <td class="label">Aktivitas</td>
                <td>: {{ $ticket->activity }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal Mulai</td>
                <td>: {{ \Carbon\Carbon::parse($ticket->permit_start)->format('d F Y') }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal Selesai</td>
                <td>: {{ \Carbon\Carbon::parse($ticket->permit_end)->format('d F Y') }}</td>
            </tr>
        </table>

        <p>Demikian surat permohonan ini kami sampaikan. Atas perhatian dan kerjasamanya, kami ucapkan terima kasih.</p>
    </div>

    <div class="footer">
        <p>Hormat kami,</p>
        <br><br><br>
        <p>____________________</p>
        <p>(Penanggung Jawab)</p>
    </div>

</body>
</html>