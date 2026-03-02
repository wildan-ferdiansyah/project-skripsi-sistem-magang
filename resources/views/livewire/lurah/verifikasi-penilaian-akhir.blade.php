<div>

    <h1 class="text-2xl text-white font-semibold mb-6">
        Verifikasi Penilaian Akhir
    </h1>

   

    <div class="relative overflow-x-auto rounded-lg shadow">
        <table class="w-full text-sm text-left text-gray-300">
            <thead class="bg-zinc-800 text-xs uppercase">
                <tr>
                    <th class="px-6 py-3">Peserta</th>
                    <th class="px-6 py-3">Total</th>
                    <th class="px-6 py-3">Predikat</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($penilaian as $item)
                    <tr class="bg-zinc-700 border-b border-gray-600 hover:bg-zinc-800">
                        <td class="px-6 py-4">
                            {{ $item->user->pesertaProfile->nama_lengkap }}
                        </td>

                        <td class="px-6 py-4 font-semibold text-green-400">
                            {{ $item->total }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $item->predikat }}
                        </td>

                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs bg-blue-600 text-white">
                                Disetujui Pembimbing
                            </span>
                        </td>

                        <td class="px-6 py-4 text-center">
                            <button wire:click="openDetail({{ $item->id }})"
                                class="px-4 py-2 bg-slate-500 hover:bg-slate-600 text-white rounded-lg text-sm">
                                Detail
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-6 text-gray-400">
                            Tidak ada penilaian menunggu verifikasi
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- MODAL DETAIL --}}
    @if ($detailModal && $selected)
        <div class="fixed inset-0 bg-black/80 flex items-center justify-center z-50">
            <div class="bg-zinc-800 w-full max-w-2xl rounded-lg p-6 border border-gray-700">

                <h2 class="text-white text-xl font-semibold mb-4">
                    Detail Penilaian
                </h2>

                <div class="text-gray-200 text-sm space-y-2">
                    <p><strong>Nama:</strong> {{ $selected->user->pesertaProfile->nama_lengkap }}</p>
                    <p><strong>Presensi:</strong> {{ $selected->nilai_presensi }}</p>
                    <p><strong>Tugas:</strong> {{ $selected->nilai_tugas }}</p>
                    <p><strong>Jurnal:</strong> {{ $selected->nilai_jurnal }}</p>
                    <p><strong>Komunikasi:</strong> {{ $selected->nilai_komunikasi }}</p>
                    <p><strong>Etika:</strong> {{ $selected->nilai_etika }}</p>

                    <hr class="border-gray-600 my-3">

                    <p class="text-lg font-semibold text-green-400">
                        Total: {{ $selected->total }} ({{ $selected->predikat }})
                    </p>

                    <p class="text-sm text-gray-400">
                        Dinilai oleh: {{ $selected->dinilaiOleh->instansiProfile->nama_lengkap ?? '-' }}
                    </p>
                </div>

                <div class="flex justify-end gap-3 mt-6">
                    <button wire:click="$set('detailModal', false)"
                        class="px-5 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg">
                        Tutup
                    </button>

                    <button wire:click="sahkan({{ $selected->id }})"
                        class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">
                        Disahkan
                    </button>
                </div>

            </div>
        </div>
    @endif

</div>
