<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Rekap Jurnal Peserta</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #000;
        }

        .kop {
            text-align: center;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th {
            background: #1f2937;
            color: white;
            padding: 6px;
            font-size: 11px;
            text-transform: uppercase;
        }

        td {
            border: 1px solid #ddd;
            padding: 6px;
            font-size: 11px;
            text-align: center;
        }

        tr:nth-child(even) {
            background: #f2f2f2;
        }

        .filter-info {
            margin-top: 10px;
            font-size: 12px;
        }

        .footer {
            margin-top: 40px;
            text-align: right;
        }
    </style>
</head>

<body>

    <div class="kop">
        {{-- <img src="{{ public_path('images/logo-kelurahan.png') }}"> --}}
        <h3>PEMERINTAH KOTA PEKALONGAN</h3>
        <h2>KELURAHAN GAMER</h2>
        <p>Jl. Pangeran Antasari No. 73 – Gamer</p>
    </div>

    <h3 style="text-align:center; margin-bottom:15px;">
        REKAP JURNAL KEGIATAN PESERTA MAGANG
    </h3>

    <div class="filter-info">
        <strong>Filter:</strong>
        Bulan: {{ $filterBulan ? $filterBulan : 'Semua' }} |
        Tahun: {{ $filterTahun ? $filterTahun : 'Semua' }}
    </div>

    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Instansi</th>
                <th>Tanggal</th>
                <th>Kegiatan</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($data as $j)
                <tr>
                    <td>{{ $j->user->pesertaProfile->nama_lengkap }}</td>
                    <td>{{ $j->user->pesertaProfile->asal_instansi }}</td>
                    <td>{{ $j->tgl_jurnal->format('d-m-Y') }}</td>
                    <td>{{ $j->kegiatan }}</td>
                    <td style="text-transform: capitalize">
                        {{ $j->approval_status }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Tidak ada data jurnal.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Pekalongan, {{ date('d F Y') }}</p>
    </div>

</body>

</html>
