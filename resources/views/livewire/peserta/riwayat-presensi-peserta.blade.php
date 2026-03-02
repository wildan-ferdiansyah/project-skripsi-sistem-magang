<div class="space-y-6">
    <h1 class="text-2xl font-semibold text-white">Riwayat Presensi</h1>

    <div class="flex gap-3 mb-4">

        <select wire:model.live="filterBulan" class="bg-zinc-800 border border-gray-700 text-gray-200 rounded-lg p-2.5">
            <option value="">Semua Bulan</option>
            @for ($m = 1; $m <= 12; $m++)
                <option value="{{ sprintf('%02d', $m) }}">
                    {{ DateTime::createFromFormat('!m', $m)->format('F') }}
                </option>
            @endfor
        </select>

        <select wire:model.live="filterTahun" class="bg-zinc-800 border border-gray-700 text-gray-200 rounded-lg p-2.5">
            <option value="">Semua Tahun</option>
            @foreach ($tahunList as $tahun)
                <option value="{{ $tahun }}">{{ $tahun }}</option>
            @endforeach
        </select>

        <select wire:model.live="filterStatus"
            class="bg-zinc-800 border border-gray-700 text-gray-200 rounded-lg p-2.5">
            <option value="">Semua Status</option>
            <option value="hadir">Hadir</option>
            <option value="izin">Izin</option>
            <option value="sakit">Sakit</option>
            <option value="alpha">Alpha</option>
        </select>

        <a href="{{ route('rekap.cetak.presensi-pdf', [
            'status' => $filterStatus,
            'bulan' => $filterBulan,
            'tahun' => $filterTahun,
        ]) }}"
            target="_blank"
            class="px-4 py-2 flex items-center bg-red-600 hover:bg-red-700 rounded-lg text-white text-sm cursor-pointer">
            Cetak PDF
        </a>

    </div>

    <div class="relative overflow-x-auto shadow-md sm:rounded-lg mt-4 mb-6">

        <table class="w-full text-sm text-left text-gray-400">

            <thead class="text-xs uppercase bg-zinc-800 text-gray-400">
                <tr>
                    <th class="px-6 py-3">Nama</th>
                    <th class="px-6 py-3 text-center">Hadir</th>
                    <th class="px-6 py-3 text-center">Izin</th>
                    <th class="px-6 py-3 text-center">Sakit</th>
                    <th class="px-6 py-3 text-center">Alpha</th>
                    <th class="px-6 py-3 text-center">Nilai (%)</th>
                </tr>
            </thead>

            <tbody>
                <tr class="bg-zinc-700 border-b border-gray-600 text-white hover:bg-zinc-800">

                    <td class="px-6 py-4">
                        {{ auth()->user()->pesertaProfile->nama_lengkap ?? '-' }}
                    </td>

                    

                    <td class="px-6 py-4 text-center text-green-400">
                        {{ $rekap['hadir'] ?? 0 }}
                    </td>

                    <td class="px-6 py-4 text-center text-yellow-400">
                        {{ $rekap['izin'] ?? 0 }}
                    </td>

                    <td class="px-6 py-4 text-center text-blue-400">
                        {{ $rekap['sakit'] ?? 0 }}
                    </td>

                    <td class="px-6 py-4 text-center text-red-400">
                        {{ $rekap['alpha'] ?? 0 }}
                    </td>

                    <td class="px-6 py-4 text-center font-semibold">
                        {{ $nilaiPresensi ?? 0 }}%
                    </td>

                </tr>
            </tbody>

        </table>
    </div>
    <hr class="w-full text-white">
    <div class="overflow-x-auto shadow-md sm:rounded-lg">
        <table class="w-full text-sm text-left text-gray-300">
            <thead class="text-xs uppercase bg-zinc-800 text-gray-400">
                <tr>
                    <th class="px-6 py-3">Tanggal</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3">Keterangan</th>
                    <th class="px-6 py-3">Bukti</th>
                    <th class="px-6 py-3">Verifikasi</th>
                    <th class="px-6 py-3 text-center">Alasan Penolakan</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($presensi as $item)
                    <tr class="bg-zinc-700 border-b border-zinc-600">
                        <td class="px-6 py-4">{{ $item->tgl_presensi }}</td>

                        <td class="px-6 py-4 capitalize">
                            <span
                                class="
                                @if ($item->status == 'hadir') text-green-400
                                @elseif($item->status == 'sakit') text-red-400
                                @elseif($item->status == 'izin') text-yellow-400
                                @else text-gray-400 @endif
                            ">
                                {{ $item->status }}
                            </span>
                        </td>

                        <td class="px-6 py-4">{{ $item->keterangan ?? 'Presensi Hadir' }}</td>

                        <td class="px-6 py-4">
                            @if ($item->surat_pendukung)
                                <a href="{{ Storage::url($item->surat_pendukung) }}" class="text-blue-400 underline"
                                    target="_blank">Lihat</a>
                            @else
                                -
                            @endif
                        </td>

                        <td class="px-6 py-4 capitalize">
                            @if ($item->approval_status == 'approved')
                                <span class="text-green-400">Disetujui</span>
                            @elseif($item->approval_status == 'rejected')
                                <span class="text-red-400">Ditolak</span>
                            @else
                                <span class="text-yellow-400">Menunggu</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">{{ $item->alasan_penolakan ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-gray-400">
                            Belum ada riwayat presensi.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>
</div>
