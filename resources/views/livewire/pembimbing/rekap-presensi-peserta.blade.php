<div>

    <div class="flex items-center gap-3 mb-4">
        <input type="text" placeholder="Cari nama peserta..." wire:model.live="search"
            class="rounded-lg text-sm bg-zinc-800 border border-gray-700 text-gray-100 p-2.5">

        <select wire:model.live="filterTahun"
            class="rounded-lg text-sm bg-zinc-800 border border-gray-700 text-gray-100 p-2.5">
            <option value="">Semua Tahun</option>
            @foreach ($tahunList as $tahun)
                <option value="{{ $tahun }}">{{ $tahun }}</option>
            @endforeach
        </select>
        <button wire:click="cetakSemua" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm cursor-pointer">
            Cetak Semua Peserta
        </button>
    </div>


    <div class="relative overflow-x-auto shadow-md sm:rounded-lg mt-4">

        <table class="w-full text-sm text-left text-gray-400">

            <thead class="text-xs uppercase bg-zinc-800 text-gray-400">
                <tr>
                    <th class="px-6 py-3">Nama</th>
                    <th class="px-6 py-3">Instansi</th>
                    <th class="px-6 py-3 text-center">Hadir</th>
                    <th class="px-6 py-3 text-center">Izin</th>
                    <th class="px-6 py-3 text-center">Sakit</th>
                    <th class="px-6 py-3 text-center">Alpha</th>
                    <th class="px-6 py-3 text-center">Nilai (%)</th>
                    <th class="px-6 py-3 text-center">Detail</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($peserta as $p)
                    <tr class="bg-zinc-700 border-b border-gray-600 text-white hover:bg-zinc-800">

                        <td class="px-6 py-4">{{ $p->pesertaProfile->nama_lengkap }}</td>
                        <td class="px-6 py-4">{{ $p->pesertaProfile->asal_instansi }}</td>

                        <td class="px-6 py-4 text-center text-green-400">{{ $p->rekap_detail['hadir'] }}</td>
                        <td class="px-6 py-4 text-center text-yellow-400">{{ $p->rekap_detail['izin'] }}</td>
                        <td class="px-6 py-4 text-center text-blue-400">{{ $p->rekap_detail['sakit'] }}</td>
                        <td class="px-6 py-4 text-center text-red-400">{{ $p->rekap_detail['alpha'] }}</td>

                        <td class="px-6 py-4 text-center font-semibold">
                            {{ $p->nilai_presensi }}%
                        </td>
                        <td class="px-6 py-4 text-center">
                            <button wire:click="showDetail({{ $p->id }})"
                                class="px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white text-xs rounded cursor-pointer">
                                Detail
                            </button>
                        </td>

                    </tr>

                @empty
                    <tr>
                        <td colspan="7" class="text-center py-6 text-gray-300">
                            Belum ada data presensi peserta.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>


    @if ($hasMore)
        <div class="flex justify-center mt-4">
            <button wire:click="loadMore"
                class="px-6 py-2 cursor-pointer text-white bg-blue-600 hover:bg-blue-700 rounded-lg">
                Lihat lebih banyak
            </button>
        </div>
    @endif


    @if ($detailModal)
        <div class="fixed inset-0 bg-black/70 flex justify-center items-center z-50">
            <div class="bg-zinc-800 p-6 rounded-lg w-[600px] border border-zinc-700">

                <h2 class="text-lg text-white mb-4">
                    Detail Presensi: {{ $detailNama }}
                </h2>



                <table class="w-full text-sm text-left text-gray-300 mb-4">
                    <thead class="bg-zinc-700 text-gray-300">
                        <tr>
                            <th class="px-4 py-2">Tanggal</th>
                            <th class="px-4 py-2">Status</th>
                            <th class="px-4 py-2">Keterangan</th>
                            <th class="px-4 py-2">Status Approval</th>

                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($detailPresensi as $d)
                            <tr class="border-b border-zinc-700">
                                <td class="px-4 py-2">{{ $d['tgl_presensi'] }}</td>
                                <td class="px-4 py-2 capitalize">{{ $d['status'] }}</td>
                                <td class="px-4 py-2">{{ $d['keterangan'] ?? '-' }}</td>
                                <td class="px-4 py-2 capitalize">{{ $d['approval_status'] ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <button wire:click="closeDetail"
                    class="px-5 py-2 rounded bg-slate-200 hover:bg-slate-400 text-black text-sm">
                    Tutup
                </button>
                <button wire:click="cetakDetail({{ $selectedUserId }})"
                    class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-md text-sm">
                    Cetak PDF
                </button>

            </div>
        </div>
    @endif

</div>
