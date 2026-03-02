<div>
    <h1 class="text-2xl text-white font-semibold">Verifikasi Jurnal Peserta

    <div class="flex items-center gap-3 mb-4 mt-7">
        <select wire:model.live="filterStatus"
            class="rounded-lg text-sm bg-zinc-800 border border-gray-700 text-gray-100 p-2.5 w-30" >
            <option value="pending">Pending</option>
            <option value="approved">Disetujui</option>
            <option value="rejected">Ditolak</option>
            <option value="">Semua</option>
        </select>
    </div>

    <div class="relative overflow-x-auto shadow-md sm:rounded-lg mt-4">
        <table class="w-full text-sm text-left text-gray-400">

            <thead class="text-xs uppercase bg-zinc-800 text-gray-400">
                <tr>
                    <th class="px-6 py-3">Nama</th>
                    <th class="px-6 py-3">Tanggal</th>
                    <th class="px-6 py-3">Kegiatan</th>
                    <th class="px-6 py-3 text-center">Status</th>
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($jurnal as $item)
                    <tr class="bg-zinc-700 border-b border-gray-600 text-white hover:bg-zinc-800">

                        <td class="px-6 py-4">{{ $item->user->pesertaProfile->nama_lengkap }}</td>

                        <td class="px-6 py-4">{{ $item->tgl_jurnal->format('d F Y') }}</td>

                        <td class="px-6 py-4">
                            {{ Str::limit($item->kegiatan, 70) }}
                        </td>

                        <td class="px-6 py-4 text-center capitalize">
                            <span @class([
                                'font-semibold',
                                'px-3 py-1 rounded-full text-xs bg-yellow-500 text-white' => $item->approval_status === 'pending',
                                'px-3 py-1 rounded-full text-xs bg-green-500 text-white' => $item->approval_status === 'approved',
                                'px-3 py-1 rounded-full text-xs bg-red-500 text-white' => $item->approval_status === 'rejected',
                            ])>
                                {{ $item->approval_status }}
                            </span>
                        </td>

                        <td class="px-6 py-4 text-center">

                            @if ($item->approval_status === 'pending')
                                <button wire:click="approve({{ $item->id }})"
                                    class="bg-green-600 hover:bg-green-700 text-xs px-4 py-1 rounded text-white cursor-pointer">
                                    Approved
                                </button>

                                <button wire:click="reject({{ $item->id }})"
                                    class="bg-red-600 hover:bg-red-700 text-xs px-4 py-1 rounded text-white cursor-pointer">
                                    Rejected
                                </button>
                            @else
                                <span class="text-gray-400 text-xs">
                                    Selesai
                                </span>
                            @endif

                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-6 text-gray-300">
                            Belum ada data jurnal peserta.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>
