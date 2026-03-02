<?php

namespace App\Services;

use App\Models\TugasSubmission;

class NilaiAkhirServices
{
  public function rataRataTugasPeserta(int $userId): float
  {
    return round(
        TugasSubmission::where('user_id', $userId)
            ->where('status', 'diterima')
            ->whereNotNull('nilai')
            ->whereHas('tugas', function ($q) {
                $q->whereNull('deleted_at'); // Hanya tugas aktif
            })
            ->avg('nilai') ?? 0,
        2
    );
  }
   
}
