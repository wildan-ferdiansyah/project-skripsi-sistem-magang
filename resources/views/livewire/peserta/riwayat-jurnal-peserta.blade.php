<div>

    <h1 class="text-2xl text-white font-semibold mb-4">Rekap Jurnal Kegiatan</h1>

    {{-- FILTER --}}
    <div class="flex gap-3">

        <select wire:model.live="filterBulan"
            class="rounded-lg text-sm bg-zinc-800 border border-gray-700 text-gray-100 p-2.5">
            <option value="">Semua Bulan</option>
            @for ($i = 1; $i <= 12; $i++)
                <option value="{{ $i }}">{{ DateTime::createFromFormat('!m', $i)->format('F') }}</option>
            @endfor
        </select>

        <select wire:model.live="filterTahun"
            class="rounded-lg text-sm bg-zinc-800 border border-gray-700 text-gray-100 p-2.5">
            <option value="">Semua Tahun</option>
            @foreach ($tahunList as $tahun)
                <option value="{{ $tahun }}">{{ $tahun }}</option>
            @endforeach
        </select>

        <button wire:click="cetakPdf"
            class="px-4 py-2 bg-red-600 hover:bg-red-700 rounded-lg text-white text-sm cursor-pointer">
            Cetak PDF
        </button>
    </div>

    {{-- TABLE --}}
    <div class="relative overflow-x-auto shadow-md sm:rounded-lg mt-4">
        <table class="w-full text-sm text-left text-gray-400">

            <thead class="text-xs uppercase bg-zinc-800 text-gray-400">
                <tr>
                    <th class="px-6 py-3">Tanggal</th>
                    <th class="px-6 py-3">Kegiatan</th>
                    <th class="px-6 py-3">Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($jurnal as $item)
                    <tr class="bg-zinc-700 border-b border-gray-600 text-white hover:bg-zinc-800">
                        <td class="px-6 py-4">{{ $item->tgl_jurnal->format('d F Y') }}</td>
                        <td class="px-6 py-4">{{ $item->kegiatan }}</td>
                        <td class="px-6 py-4 capitalize">{{ $item->approval_status }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center py-6 text-gray-300">
                            Belum ada data jurnal.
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

</div>
