<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Aspirasi Mahasiswa Politeknik Astra</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #1e293b;
            margin: 0;
            padding: 0;
            font-size: 11px;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #8b5cf6;
            padding-bottom: 15px;
        }
        .title {
            font-size: 18px;
            font-weight: bold;
            color: #8b5cf6;
            text-transform: uppercase;
            margin: 0;
        }
        .subtitle {
            font-size: 11px;
            color: #64748b;
            margin: 5px 0 0 0;
        }
        .meta-info {
            margin-bottom: 20px;
            font-size: 10px;
            color: #475569;
        }
        .meta-info table {
            width: 100%;
        }
        .meta-info td {
            padding: 2px 0;
        }
        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .report-table th {
            background-color: #8b5cf6;
            color: #ffffff;
            font-weight: bold;
            text-transform: uppercase;
            padding: 8px 10px;
            text-align: left;
            border: 1px solid #7c3aed;
            font-size: 10px;
        }
        .report-table td {
            padding: 8px 10px;
            border: 1px solid #e2e8f0;
            vertical-align: top;
        }
        .report-table tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .badge {
            display: inline-block;
            padding: 3px 8px;
            font-size: 9px;
            font-weight: bold;
            border-radius: 20px;
            text-transform: uppercase;
        }
        .badge-proses {
            background-color: #fef3c7;
            color: #d97706;
        }
        .badge-tinjau {
            background-color: #e0f2fe;
            color: #0284c7;
        }
        .badge-ajukan {
            background-color: #f3e8ff;
            color: #7c3aed;
        }
        .badge-setujui {
            background-color: #dcfce7;
            color: #16a34a;
        }
        .badge-tolak {
            background-color: #fee2e2;
            color: #dc2626;
        }
        .footer {
            position: fixed;
            bottom: -30px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 8px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 5px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1 class="title">Laporan Aspirasi Mahasiswa</h1>
        <h2 class="title" style="font-size: 13px; color: #3b82f6; margin-top: 2px;">Politeknik Astra</h2>
        <p class="subtitle">Majelis Perwakilan Mahasiswa (MPM) - Astra Polytechnic Student Representative Assembly</p>
    </div>

    <div class="meta-info">
        <table>
            <tr>
                <td style="width: 15%; font-weight: bold;">Departemen:</td>
                <td style="width: 35%;">{{ $filterDeptName }}</td>
                <td style="width: 20%; font-weight: bold; text-align: right;">Tanggal Cetak:</td>
                <td style="width: 30%; text-align: right;">{{ date('d-m-Y H:i') }}</td>
            </tr>
            <tr>
                <td style="font-weight: bold;">Bulan:</td>
                <td>{{ $filterMonthName }}</td>
                <td style="font-weight: bold; text-align: right;">Petugas Cetak:</td>
                <td style="text-align: right;">MPM Admin Portal</td>
            </tr>
        </table>
    </div>

    <table class="report-table">
        <thead>
            <tr>
                <th style="width: 12%;">ID / Tgl</th>
                <th style="width: 15%;">Kategori</th>
                <th style="width: 15%;">Departemen</th>
                <th style="width: 15%;">Judul</th>
                <th style="width: 20%;">Deskripsi</th>
                <th style="width: 10%;">Status</th>
                <th style="width: 13%;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($aspirations as $asp)
                <tr>
                    <td style="font-family: monospace; font-weight: bold; font-size: 9px;">
                        {{ $asp->id_aspirasi }}<br>
                        <span style="font-weight: normal; color: #64748b; font-family: sans-serif; font-size: 8px;">
                            {{ $asp->created_at->format('d/m/y') }}
                        </span>
                    </td>
                    <td>{{ $asp->kategori->nama_kategori }}</td>
                    <td>{{ $asp->departemen->nama_departemen }}</td>
                    <td style="font-weight: bold;">{{ $asp->judul }}</td>
                    <td>{{ $asp->deskripsi }}</td>
                    <td>
                        @php
                            $statusClass = str_replace(' ', '-', $asp->status);
                        @endphp
                        <span class="badge badge-{{ $statusClass }}">{{ $asp->status }}</span>
                    </td>
                    <td>
                        @if($asp->status === 'di tolak')
                            <span style="color: #dc2626; font-size: 9px;">Alasan:</span> {{ $asp->alasan_penolakan }}
                        @elseif($asp->status === 'di setujui')
                            <span style="color: #16a34a; font-size: 9px;">Disetujui</span>
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; color: #94a3b8; font-style: italic; padding: 20px;">
                        Tidak ada data aspirasi mahasiswa yang ditemukan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dokumen ini dibuat otomatis oleh Sistem Aspirasi Mahasiswa Politeknik Astra &copy; {{ date('Y') }}.
    </div>

</body>
</html>
