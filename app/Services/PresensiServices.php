<?php

namespace App\Services;

use App\Models\HariLibur;
use App\Models\Presensi;
use Carbon\CarbonPeriod;

class PresensiServices
{
    public function getTotalHariKerja($pengajuan): int
    {
        $start = $pengajuan->tgl_mulai;
        $end   = $pengajuan->tgl_selesai;

        $hariLibur = HariLibur::pluck('tanggal')->toArray();
        $period = CarbonPeriod::create($start, $end);

        $hariKerja = 0;

        foreach ($period as $date) {
            if ($date->isWeekend()) continue;
            if (in_array($date->format('Y-m-d'), $hariLibur)) continue;
            $hariKerja++;
        }

        return $hariKerja;
    }
    public function hitungPresensi($pengajuan): float
    {
        $start = $pengajuan->tgl_mulai;
        $end   = $pengajuan->tgl_selesai;

        $hariLibur = HariLibur::pluck('tanggal')->toArray();
        $period = CarbonPeriod::create($start, $end);

        $hariKerja = 0;

        foreach ($period as $date) {
            if ($date->isWeekend()) continue;
            if (in_array($date->format('Y-m-d'), $hariLibur)) continue;
            $hariKerja++;
        }

        if ($hariKerja === 0) return 0;

        $presensi = Presensi::where('user_id', $pengajuan->user_id)
            ->whereBetween('tgl_presensi', [$start, $end])
            ->where('approval_status', 'approved')
            ->get();

        $hadir = $presensi->where('status', 'hadir')->count();
        $izin  = $presensi->where('status', 'izin')->count();
        $sakit = $presensi->where('status', 'sakit')->count();

        $alpha = max(0, $hariKerja - ($hadir + $izin + $sakit));

        $poin =
            ($hadir * 1.0) +
            ($sakit * 0.9) +
            ($izin * 0.8);

        return round(($poin / $hariKerja) * 100, 2);
    }
}
