<div>

    <div class="flex items-center gap-3 mb-4">

        <select wire:model.live="filterStatus"
            class="rounded-lg text-sm bg-zinc-800 border border-gray-700 text-gray-100 p-2.5">
            <option value="semua">Semua Status</option>
            <option value="menunggu">Menunggu</option>
            <option value="verifikasi">Verifikasi</option>
            <option value="diterima">Diterima</option>
            <option value="ditolak">Ditolak</option>
        </select>

        <select wire:model.live="filterBulan"
            class="rounded-lg text-sm bg-zinc-800 border border-gray-700 text-gray-100 p-2.5">
            <option value="">Semua Bulan</option>
            @for ($m = 1; $m <= 12; $m++)
                <option value="{{ sprintf('%02d', $m) }}">
                    {{ DateTime::createFromFormat('!m', $m)->format('F') }}
                </option>
            @endfor
        </select>

        {{-- FILTER TAHUN --}}
        <select wire:model.live="filterTahun"
            class="rounded-lg text-sm bg-zinc-800 border border-gray-700 text-gray-100 p-2.5">
            <option value="">Semua Tahun</option>
            @foreach ($tahunList as $tahun)
                <option value="{{ $tahun }}">{{ $tahun }}</option>
            @endforeach
        </select>

        {{-- TOMBOL CETAK PDF --}}
        <a href="{{ route('rekap.cetak-pdf', [
            'status' => $filterStatus,
            'bulan' => $filterBulan,
            'tahun' => $filterTahun,
        ]) }}"
            target="_blank" class="px-4 py-2 bg-red-600 hover:bg-red-700 rounded-lg text-white text-sm cursor-pointer">
            Cetak PDF
        </a>

    </div>


    {{-- TABLE --}}
    <div class="relative overflow-x-auto shadow-md sm:rounded-lg mt-4">
        <table class="w-full text-sm text-left text-gray-400">

            <thead class="text-xs uppercase bg-zinc-800 text-gray-400">
                <tr>
                    <th class="px-6 py-3">Nama</th>
                    <th class="px-6 py-3">Instansi</th>
                    <th class="px-6 py-3">Tgl Pengajuan</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3">Unit</th>
                    <th class="px-6 py-3">Surat Pengantar</th>
                    <th class="px-6 py-3">Surat Balasan</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($query as $item)
                    <tr class="bg-zinc-700 border-b border-gray-600 text-white hover:bg-zinc-800">

                        {{-- Nama --}}
                        <td class="px-6 py-4">
                            {{ $item->user->pesertaProfile->nama_lengkap }}
                        </td>

                        {{-- Instansi --}}
                        <td class="px-6 py-4">
                            {{ $item->user->pesertaProfile->asal_instansi }}
                        </td>

                        {{-- Tanggal Pengajuan --}}
                        <td class="px-6 py-4">
                            {{ $item->tgl_pengajuan->format('d F Y') }}
                        </td>

                        {{-- Status --}}
                        <td class="px-6 py-4 capitalize">
                            <span
                                class="
                                @if ($item->status == 'menunggu') text-yellow-400
                                @elseif($item->status == 'verifikasi') text-blue-400
                                @elseif($item->status == 'diterima') text-green-400
                                @else text-red-400 @endif
                            ">
                                {{ $item->status }}
                            </span>
                        </td>

                        {{-- Unit --}}
                        <td class="px-6 py-4">
                            {{ $item->unit->nama_unit ?? '-' }}
                        </td>

                        {{-- Surat Pengantar --}}
                        <td class="px-6 py-4">
                            <a href="{{ Storage::url($item->surat_pengantar) }}" target="_blank"
                                class="text-blue-400 underline">Lihat File</a>
                        </td>

                        {{-- Surat Balasan --}}
                        <td class="px-6 py-4">
                            @if ($item->surat_balasan)
                                <a href="{{ Storage::url($item->surat_balasan) }}" target="_blank"
                                    class="text-blue-400 underline">Lihat Surat</a>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-6 text-gray-300">
                            Belum ada pengajuan yang ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    {{-- LOAD MORE --}}
    @if ($hasMore)
        <div class="flex justify-center mt-4">
            <button wire:click="loadMore"
                class="px-6 py-2 cursor-pointer text-white bg-blue-600 hover:bg-blue-700 rounded-lg">
                Lihat lebih banyak
            </button>
        </div>
    @endif

</div>
