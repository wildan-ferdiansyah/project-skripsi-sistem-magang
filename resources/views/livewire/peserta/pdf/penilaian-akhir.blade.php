<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Penilaian Akhir</title>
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

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        table th,
        table td {
            border: 1px solid #000;
            padding: 6px;
            
        }

        .no-border td {
            border: none;
            padding: 4px;
        }

        .ttd {
            margin-top: 60px;
            width: 100%;
            text-align: center;
        }

        .ttd td {
            border: none;
        }
    </style>
</head>

<body>

    {{-- KOP SURAT --}}
     <div class="kop">
        <img src="{{ public_path('images/logo-kelurahan.png') }}">
        <h3>PEMERINTAH KOTA PEKALONGAN</h3>
        <h2>KELURAHAN GAMER</h2>
        <p>Jl. Pangeran Antasari No. 73 – Gamer</p>
    </div>

    <h3 style="text-align:center; margin-bottom:15px;">
        SURAT PENILAIAN AKHIR MAGANG
    </h3>

    {{-- DATA PESERTA --}}
    <table class="no-border">
        <tr>
            <td width="30%">Nama Peserta</td>
            <td>: {{ $penilaian->user->pesertaProfile->nama_lengkap }}</td>
        </tr>
        <tr>
            <td>Unit Penempatan</td>
            <td>: {{ $penilaian->pengajuan->unit->nama_unit }}</td>
        </tr>
    </table>

    {{-- TABEL NILAI --}}
    <table>
        <tr>
            <th>Komponen</th>
            <th>Nilai</th>
        </tr>
        <tr>
            <td>Presensi</td>
            <td>{{ number_format($penilaian->nilai_presensi, 2) }}</td>
        </tr>
        <tr>
            <td>Tugas</td>
            <td>{{ number_format($penilaian->nilai_tugas, 2) }}</td>
        </tr>
        <tr>
            <td>Jurnal</td>
            <td>{{ number_format($penilaian->nilai_jurnal, 2) }}</td>
        </tr>
        <tr>
            <td>Komunikasi</td>
            <td>{{ number_format($penilaian->nilai_komunikasi, 2) }}</td>
        </tr>
        <tr>
            <td>Etika</td>
            <td>{{ number_format($penilaian->nilai_etika, 2) }}</td>
        </tr>
        <tr>
            <th>Total Nilai</th>
            <th>{{ number_format($penilaian->total, 2) }}</th>
        </tr>
        <tr>
            <th>Predikat</th>
            <th>{{ $penilaian->predikat }}</th>
        </tr>
    </table>

    {{-- TTD --}}
    <table class="ttd">
        <tr>
            <td>
                Pembimbing<br><br>
                <img src="{{ $ttdPembimbing }}" height="80"><br>
                <strong>{{ $penilaian->dinilaiOleh->instansiProfile->nama_lengkap }}</strong><br>
                {{ $penilaian->dinilaiOleh->instansiProfile->jabatan }}
            </td>
            <td>
                Lurah<br><br>
                <img src="{{ $ttdLurah }}" height="80"><br>
                <strong>{{ $penilaian->diverifikasiOleh->instansiProfile->nama_lengkap }}</strong><br>
                {{ $penilaian->diverifikasiOleh->instansiProfile->jabatan }}
            </td>
        </tr>
    </table>

</body>

</html>
