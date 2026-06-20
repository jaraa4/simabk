<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Presensi - {{ $jadwal->nama_program }}</title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; color: #000; line-height: 1.5; padding: 40px; }
        .header { text-align: center; border-bottom: 3px solid #000; padding-bottom: 20px; margin-bottom: 30px; }
        .header h1 { margin: 0; font-size: 24px; text-transform: uppercase; }
        .header p { margin: 5px 0 0 0; font-size: 16px; }
        .info-table { width: 100%; margin-bottom: 30px; }
        .info-table td { padding: 5px 0; vertical-align: top; }
        .info-table td:first-child { width: 150px; font-weight: bold; }
        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 40px; }
        .data-table th, .data-table td { border: 1px solid #000; padding: 10px; text-align: center; }
        .data-table th { background-color: #f2f2f2; font-weight: bold; }
        .data-table .text-left { text-align: left; }
        .signature { width: 300px; float: right; text-align: center; margin-top: 40px; }
        .signature p { margin: 0 0 80px 0; }
        
        @media print {
            body { padding: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; font-size: 16px; cursor: pointer;">🖨️ Cetak Sekarang</button>
        <button onclick="window.close()" style="padding: 10px 20px; font-size: 16px; cursor: pointer;">❌ Tutup</button>
    </div>

    <div class="header">
        <h1>REKAPITULASI PRESENSI SISWA</h1>
        <p>SMK Farmako Medika Plus Bogor</p>
    </div>

    <table class="info-table">
        <tr>
            <td>Jurusan</td>
            <td>: {{ $jadwal->nama_program }}</td>
            <td>Wali Kelas</td>
            <td>: {{ $jadwal->instruktur }}</td>
        </tr>
        <tr>
            <td>Hari</td>
            <td>: {{ $jadwal->hari }} (Cetak: {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }})</td>
            <td>Waktu</td>
            <td>: {{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }} WIB</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="30%">Nama Lengkap</th>
                <th width="20%">NISN / NIK</th>
                <th width="20%">Waktu Absen</th>
                <th width="25%">Status Kehadiran</th>
            </tr>
        </thead>
        <tbody>
            @forelse($jadwal->presensis as $index => $presensi)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="text-left">{{ $presensi->wargaBelajar->nama ?? '-' }}</td>
                    <td>{{ $presensi->wargaBelajar->nik_nisn ?? '-' }}</td>
                    <td>{{ $presensi->created_at->format('H:i:s') }}</td>
                    <td>
                        @if($presensi->status == 'hadir')
                            <strong>Hadir</strong>
                        @else
                            {{ ucfirst($presensi->status) }}
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="padding: 20px; font-style: italic;">Belum ada data presensi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="signature">
        <p>Bogor, {{ \Carbon\Carbon::now()->format('d F Y') }}<br>Instruktur Kelas,</p>
        <strong>{{ $jadwal->instruktur }}</strong>
    </div>
</body>
</html>
