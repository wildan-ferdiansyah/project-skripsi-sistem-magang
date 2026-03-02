<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Rekap Pengajuan Magang</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #000;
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

        .subtitle {
            font-size: 14px;
            margin-bottom: 20px;
            text-align: center;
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
            font-size: 10px;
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

    <div class="kop">
        <img src="{{ public_path('images/logo-kelurahan.png') }}">
        <h3>PEMERINTAH KOTA PEKALONGAN</h3>
        <h2>KELURAHAN GAMER</h2>
        <p>Jl. Pangeran Antasari No. 73 – Gamer</p>
    </div>

    <h3 style="text-align:center; margin-bottom:10px;">
        REKAP PENGAJUAN MAGANG
    </h3>
    <div class="subtitle">
        Periode:
        {{ request('bulan') ? DateTime::createFromFormat('!m', request('bulan'))->format('F') : 'Semua Bulan' }}
        {{ $filterTahun ?: '' }}
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Peserta</th>
                <th>Unit Penempatan</th>
                <th>Tanggal Pengajuan</th>
                <th>Status</th>
                <th>Keterangan</th> 
            </tr>
        </thead>

        <tbody>
            @forelse ($data as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $item->user->pesertaProfile->nama_lengkap }}</td>
                    <td>{{ $item->unit->nama_unit ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tgl_pengajuan)->format('d/m/Y') }}</td>
                    <td class="status">{{ $item->status }}</td>
                    <td>{{ $item->keterangan ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;">
                        Tidak ada data pengajuan
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>{{ date('d F Y') }}</p>
    </div>

</body>

</html>
