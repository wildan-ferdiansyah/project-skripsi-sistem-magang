<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Detail Presensi</title>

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

    <div class="kop">
        <img src="{{ public_path('images/logo-kelurahan.png') }}">
        <h3>PEMERINTAH KOTA PEKALONGAN</h3>
        <h2>KELURAHAN GAMER</h2>
        <p>Jl. Pangeran Antasari No. 73 – Gamer</p>
    </div>

    <h3 style="text-align:center; margin-bottom:15px;">
        REKAP PRESENSI PESERTA
    </h3>

    <div class="info">
        Nama : {{ $peserta->pesertaProfile->nama_lengkap }} <br>
        Instansi : {{ $peserta->pesertaProfile->asal_instansi }} <br>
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
            @foreach ($presensi as $p)
                <tr>
                    <td>{{ $p->tgl_presensi }}</td>
                    <td style="text-transform: capitalize">{{ $p->status }}</td>
                    <td style="text-transform: capitalize">{{ $p->keterangan ?? '-' }}</td>
                    <td style="text-transform: capitalize">{{ $p->approval_status ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

   <div class="footer">
        <p>{{ date('d F Y') }}</p>
    </div>

</body>

</html>
