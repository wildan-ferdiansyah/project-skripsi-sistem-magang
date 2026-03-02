<?php

use App\Livewire\Dashboard;
use App\Livewire\JurnalPeserta;
use App\Livewire\KelolaHariLibur;
use App\Livewire\KelolaPengajuan;
use App\Livewire\KelolaPetugas;
use App\Livewire\KelolaPresensi;
use App\Livewire\KelolaTugas;
use App\Livewire\KelolaUnit;
use App\Livewire\Landing;
use App\Livewire\PresensiPeserta;
use App\Livewire\LihatDaftarPeserta;
use App\Livewire\Login;
use App\Livewire\LurahDashboard;
use App\Livewire\NilaiPeserta;
use App\Livewire\PembimbingDashboard;
use App\Livewire\Pengajuan;
use App\Livewire\PenilaianAkhir;
use App\Livewire\PenilaianTugas;
use App\Livewire\Peserta;
use App\Livewire\ProfilPeserta;
use App\Livewire\Register;
use App\Livewire\RekapJurnalPeserta;
use App\Livewire\RekapPengajuanSekretariat;
use App\Livewire\RekapPresensiPeserta;
use App\Livewire\RiwayatJurnalPeserta;
use App\Livewire\RiwayatPresensiPeserta;
use App\Livewire\TugasPeserta;
use App\Livewire\User;
use App\Livewire\VerifikasiJurnal;
use App\Livewire\VerifikasiPengajuan;
use App\Livewire\VerifikasiPenilaianAkhir;
use App\Livewire\VerifyEmail;
use App\Models\User as ModelsUser;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Landing User
Route::get('/', Landing::class);


// Auth

Route::get('/email/verify/{id}/{hash}', function ($id, $hash) {
    $user = ModelsUser::findOrFail($id);

    if (! hash_equals(sha1($user->getEmailForVerification()), $hash)) {
        abort(403, 'Link verifikasi tidak valid');
    }

    if (! $user->hasVerifiedEmail()) {
        $user->markEmailAsVerified();
        event(new Verified($user));
    }
    return redirect('login')->with('success', 'Email berhasil diverifikasi! Silahkan login'); 
})->middleware(['signed'])->name('verification.verify');

Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();

    return back()->with('message', 'Link verifikasi telah dikirim ulang!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

Route::get('/login', Login::class)->name('login');
Route::get('/register', Register::class)->name('register');

// Sekretariat
Route::middleware(['auth', 'verified'])->group(function() {
    Route::get('/sekretariat/dashboard', Dashboard::class)->name('sekretariat-dashboard');
    Route::get('/sekretariat/kelola-pengajuan', KelolaPengajuan::class)->name('sekretariat-kelola-pengajuan');
    Route::get('/sekretariat/rekap-pengajuan', RekapPengajuanSekretariat::class)->name('sekretariat-rekap-pengajuan');
    Route::get('/sekretariat/rekap/cetak', [RekapPengajuanSekretariat::class, 'cetakPdf'])
        ->name('rekap.cetak-pdf');
    Route::get('/sekretariat/kelola-petugas', KelolaPetugas::class)->name('sekretariat-kelola-petugas');
    Route::get('/sekretariat/kelola-unit', KelolaUnit::class)->name('sekretariat-kelola-unit');
    Route::get('/sekretariat/kelola-hari-libur', KelolaHariLibur::class)->name('sekretariat-kelola-hari-libur');
});


// User
Route::middleware(['auth', 'verified'])->group(function() {
    Route::get('/peserta/home', User::class)->name('peserta-home');
    Route::get('/peserta/pengajuan', Pengajuan::class)->name('peserta-pengajuan');
    Route::get('/peserta/profil', ProfilPeserta::class)->name('peserta-profil');
    Route::get('/peserta/presensi', PresensiPeserta::class)->name('peserta-presensi');
    Route::get('/peserta/riwayat-presensi', RiwayatPresensiPeserta::class)->name('peserta-riwayat-presensi');
    Route::get('/peserta/rekap/cetak', [RiwayatPresensiPeserta::class, 'cetakPdf'])
             ->name('rekap.cetak.presensi-pdf');
    Route::get('/peserta/jurnal', JurnalPeserta::class)->name('peserta-jurnal');
    Route::get('/peserta/riwayat-jurnal', RiwayatJurnalPeserta::class)->name('peserta-riwayat-jurnal');
    Route::get('/peserta/tugas-submission', TugasPeserta::class)->name('peserta-tugas-submission');
    Route::get('/peserta/nilai-akhir', NilaiPeserta::class)->name('peserta-nilai-akhir');

});

// Lurah
Route::middleware(['auth', 'verified'])->group(function() {
    Route::get('/lurah/dashboard', LurahDashboard::class)->name('lurah-dashboard');
    Route::get('/lurah/verifikasi-pengajuan', VerifikasiPengajuan::class)->name('lurah-verifikasi-pengajuan');
    Route::get('/lurah/daftar-peserta', LihatDaftarPeserta::class)->name('lurah-daftar-peserta');
    Route::get('/lurah/verifikasi-penilaian-akhir', VerifikasiPenilaianAkhir::class)->name('lurah-verifikasi-penilaian-akhir');

});


// Pembimbing
Route::middleware(['auth', 'verified'])->group(function() {
    Route::get('/pembimbing/dashboard', PembimbingDashboard::class)->name('pembimbing-dashboard');
    Route::get('/pembimbing/kelola-presensi', KelolaPresensi::class)->name('pembimbing-kelola-presensi');
    Route::get('/pembimbing/rekap-presensi', RekapPresensiPeserta::class)->name('pembimbing-rekap-presensi');
    Route::get('/pembimbing/rekap-presensi/{id}/pdf', 
    [RekapPresensiPeserta::class, 'detail'])
    ->name('pembimbing.rekap-presensi.pdf');
    Route::get('/pembimbing/verifikasi-jurnal', VerifikasiJurnal::class)->name('pembimbing-verifikasi-jurnal');
    Route::get('/pembimbing/rekap-jurnal', RekapJurnalPeserta::class)->name('pembimbing-rekap-jurnal');
    Route::get('/pembimbing/kelola-tugas', KelolaTugas::class)->name('pembimbing-kelola-tugas');
    Route::get('/pembimbing/penilaian-tugas', PenilaianTugas::class)->name('pembimbing-penilaian-tugas');
    Route::get('/pembimbing/penilaian-akhir', PenilaianAkhir::class)->name('pembimbing-penilaian-akhir');

});

