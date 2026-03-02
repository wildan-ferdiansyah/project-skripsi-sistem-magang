<div class="space-y-10">

    <h1 class="text-2xl font-semibold text-white">Kelola Presensi Peserta</h1>

    <div class="bg-zinc-800 p-6 rounded-lg shadow border border-zinc-700">
        <h2 class="text-xl text-white mb-4">Presensi Hari Ini {{ date('d F Y') }} </h2>

        <table class="w-full text-sm text-left text-gray-300">
            <thead class="bg-zinc-700 text-gray-300">
                <tr>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Instansi</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($peserta as $p)
                    <tr class="border-b border-zinc-700">
                        <td class="px-4 py-3">{{ $p->pesertaProfile->nama_lengkap }}</td>
                        <td class="px-4 py-3">{{ $p->pesertaProfile->asal_instansi }}</td>
                        <td class="px-4 py-3 flex gap-3">

                            <button wire:click="hadir({{ $p->id }})"
                                class="bg-green-600 hover:bg-green-700 px-4 py-1 rounded text-white text-xs">
                                Hadir
                            </button>

                            <button wire:click="alpha({{ $p->id }})"
                                class="bg-red-600 hover:bg-red-700 px-4 py-1 rounded text-white text-xs">
                                Alpha
                            </button>

                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="bg-zinc-800 p-6 rounded-lg shadow border border-zinc-700">
        <h2 class="text-xl text-white mb-4">Pengajuan Izin / Sakit Pending</h2>

        @forelse($pending as $p)
            <div class="p-4 border border-zinc-600 rounded-lg mb-3 bg-zinc-700">
                <p class="text-white text-sm">
                    {{ $p->user->pesertaProfile->nama_lengkap }} –
                    <span class="capitalize">{{ $p->status }}</span>
                </p>

                @if ($p->surat_pendukung)
                    <a href="{{ Storage::url($p->surat_pendukung) }}" target="_blank"
                        class="text-blue-400 underline text-xs">Lihat Bukti</a>
                @endif

                <p class="text-gray-300 text-xs mt-1">{{ $p->keterangan }}</p>

                <div class="flex gap-3 mt-3">
                    <button wire:click="approve({{ $p->id }})"
                        class="px-4 py-1 bg-green-600 hover:bg-green-700 rounded text-white text-xs">
                        Setujui
                    </button>

                    <button wire:click="$set('selectedPresensi', {{ $p->id }})"
                        class="px-4 py-1 bg-red-600 hover:bg-red-700 rounded text-white text-xs">
                        Tolak
                    </button>

                </div>
                @if ($selectedPresensi == $p->id)
                    <div class="mt-3">
                        <textarea wire:model="alasanPenolakan" class="w-full p-2 text-sm rounded bg-zinc-800 text-white border border-zinc-600"
                            placeholder="Masukkan alasan penolakan..."></textarea>

                        <button wire:click="reject"
                            class="mt-2 px-3 py-1 bg-red-700 hover:bg-red-800 text-white text-xs rounded">
                            Konfirmasi Tolak
                        </button>
                    </div>
                @endif
            </div>

        @empty
            <p class="text-gray-400 text-sm">Tidak ada presensi pending.</p>
        @endforelse
    </div>

</div>
