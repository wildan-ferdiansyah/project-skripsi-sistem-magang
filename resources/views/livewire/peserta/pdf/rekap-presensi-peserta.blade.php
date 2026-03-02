<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Presensi Peserta</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 13px;
        }

        .kop {
            text-align: center;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .kop img {
            width: 70px;
            position: absolute;
            left: 40px;
            top: 4px;
        }

        h2,
        h3 {
            margin: 0;
        }

        .header {
            text-align: center;
            margin-bottom: 10px;
        }

        .header h2 {
            margin: 0;
            font-size: 20px;
            text-transform: uppercase;
        }

        .info {
            margin: 20px 0;
            font-size: 13px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th {
            background: #1f2937;
            color: white;
            padding: 8px;
            font-size: 12px;
            text-transform: uppercase;
        }

        td {
            border: 1px solid #ddd;
            padding: 7px;
            font-size: 12px;
            text-align: center;
        }

        tr:nth-child(even) {
            background: #f2f2f2;
        }

        .footer {
            margin-top: 40px;
            text-align: right;
        }
    </style>
</head>

<body>
    @php
        use Carbon\Carbon;
    @endphp
    <div class="kop">
        <img src="{{ public_path('images/logo-kelurahan.png') }}">
        <h3>PEMERINTAH KOTA PEKALONGAN</h3>
        <h2>KELURAHAN GAMER</h2>
        <p>Jl. Pangeran Antasari No. 73 – Gamer</p>
    </div>

    <h3 style="text-align:center; margin-bottom:15px;">
        REKAP PRESENSI
    </h3>

    <div class="info">
        <p>Nama Peserta : {{ $peserta->nama_lengkap }}</p>
        <p>Instansi : {{ $peserta->asal_instansi }}</p>

        @if (!empty($bulan))
            <p>
                Bulan:
                {{ Carbon::create()->month((int) $bulan)->translatedFormat('F') }}
            </p>
        @endif

        @if ($tahun)
            <p>Tahun: {{ $tahun }}</p>
        @endif

        @if ($status)
            <p><strong>Status :</strong> {{ ucfirst($status) }}</p>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Keterangan</th>
                <th>Verifikasi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($data as $item)
                <tr>
                    <td>{{ $item->tgl_presensi }}</td>
                    <td>{{ ucfirst($item->status) }}</td>
                    <td>{{ $item->keterangan ?? '-' }}</td>
                    <td>
                        @if ($item->approval_status == 'approved')
                            Disetujui
                        @elseif($item->approval_status == 'rejected')
                            Ditolak
                        @else
                            Menunggu
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align:center;">Tidak ada data presensi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>{{ date('d F Y') }}</p>
    </div>

</body>

</html>
