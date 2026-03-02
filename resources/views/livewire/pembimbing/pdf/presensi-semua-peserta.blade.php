<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Rekap Presensi Semua Peserta</title>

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
            background: #f9f9f9;
        }

        .footer {
            margin-top: 40px;
            text-align: right;
        }
    </style>
</head>

<body>

    <div class="kop">
        <h3>PEMERINTAH KOTA PEKALONGAN</h3>
        <h2>KELURAHAN GAMER</h2>
        <p>Jl. Pangeran Antasari No. 73 – Gamer</p>
    </div>

    <h3 style="text-align:center; margin-bottom:15px;">
        REKAP PRESENSI SEMUA PESERTA
    </h3>

    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Instansi</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Keterangan</th>
                <th>Verifikasi</th>
                <th>Alasan Penolakan</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($dataPresensi as $data)
                @foreach ($data['presensi'] as $p)
                    <tr>
                        <td>{{ $data['peserta']->pesertaProfile->nama_lengkap }}</td>
                        <td>{{ $data['peserta']->pesertaProfile->asal_instansi }}</td>
                        <td>{{ $p->tgl_presensi }}</td>
                        <td style="text-transform: capitalize">{{ $p->status }}</td>
                        <td style="text-transform: capitalize">{{ $p->keterangan ?? '-' }}</td>
                        <td style="text-transform: capitalize">{{ $p->approval_status ?? '-' }}</td>
                        <td>{{ $p->alasan_penolakan ?? '-' }}</td>
                    </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Pekalongan, {{ date('d F Y') }}</p>
    </div>

</body>

</html>
