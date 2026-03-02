<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Rekap Jurnal Peserta</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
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

        .info {
            margin: 20px 0;
            font-size: 13px;
        }

        .footer {
            margin-top: 40px;
            text-align: right;
        }

        .capitalize {
            text-transform: capitalize;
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
        REKAP JURNAL KEGIATAN
    </h3>

    <div class="info">
        <p>Nama Peserta : {{ $user->pesertaProfile->nama_lengkap }}</p>
        <p>Instansi : {{ $user->pesertaProfile->asal_instansi }}</p>

        @if (!empty($filterBulan))
            <p>
                Bulan :
                {{ Carbon::create()->month((int) $filterBulan)->translatedFormat('F') }}
            </p>
        @endif

        @if (!empty($filterTahun))
            <p>
                Tahun : {{ $filterTahun }}
            </p>
        @endif
    </div>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Kegiatan</th>
                <th>Verifikasi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($data as $item)
                <tr>
                    <td>{{ $item->tgl_jurnal->format('Y-m-d') }}</td>
                    <td>{{ $item->kegiatan }}</td>
                    <td class="capitalize">{{ $item->approval_status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align:center;">Tidak ada data jurnal.</td>
                </tr>
            @endforelse
        </tbody>

    </table>

    <p class="footer">{{ date('d F Y') }}</p>

</body>

</html>
