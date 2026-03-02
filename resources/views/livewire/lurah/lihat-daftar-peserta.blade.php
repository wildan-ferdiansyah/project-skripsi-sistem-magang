<div>

    <h1 class="text-2xl font-semibold text-white mb-4">Daftar Peserta Magang Aktif</h1>

    <div class="flex items-center gap-3 mb-4">

        <input type="text" wire:model.live="search"
            class="rounded-lg text-sm bg-zinc-800 border border-gray-700 text-gray-100 p-2.5 w-[400px]"
            placeholder="Cari berdasarkan Nama">

        <select wire:model.live="filterUnit"
            class="rounded-lg text-sm bg-zinc-800 border border-gray-700 text-gray-100 p-2.5">
            <option value="">Semua Unit</option>
            @foreach ($unitList as $unit)
                <option value="{{ $unit->id }}">{{ $unit->nama_unit }}</option>
            @endforeach
        </select>

        <select wire:model.live="filterBulan"
            class="rounded-lg text-sm bg-zinc-800 border border-gray-700 text-gray-100 p-2.5">
            <option value="">Semua Bulan</option>
            @for ($m = 1; $m <= 12; $m++)
                <option value="{{ $m }}">{{ DateTime::createFromFormat('!m', $m)->format('F') }}</option>
            @endfor
        </select>

        <select wire:model.live="filterTahun"
            class="rounded-lg text-sm bg-zinc-800 border border-gray-700 text-gray-100 p-2.5">
            <option value="">Semua Tahun</option>
            @foreach ($tahunList as $tahun)
                <option value="{{ $tahun }}">{{ $tahun }}</option>
            @endforeach
        </select>

    </div>

    <div class="relative overflow-x-auto shadow-md sm:rounded-lg mt-4">
        <table class="w-full text-sm text-left text-gray-400">
            <thead class="text-xs uppercase bg-zinc-800 text-gray-400">
                <tr>
                    <th class="px-6 py-3">Nama</th>
                    <th class="px-6 py-3">Instansi</th>
                    <th class="px-6 py-3">Unit</th>
                    <th class="px-6 py-3">Pembimbing</th>
                    <th class="px-6 py-3">Tgl Mulai</th>
                    <th class="px-6 py-3">Tgl Selesai</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($peserta as $item)
                    <tr class="bg-zinc-700 border-b border-gray-600 text-white">
                        <td class="px-6 py-4">{{ $item->user->pesertaProfile->nama_lengkap }}</td>
                        <td class="px-6 py-4">{{ $item->user->pesertaProfile->asal_instansi }}</td>
                        <td class="px-6 py-4">{{ $item->unit->nama_unit }}</td>
                        <td class="px-6 py-4">{{ $item->unit->pembimbing->instansiProfile->nama_lengkap ?? '-' }}</td>
                        <td class="px-6 py-4">{{ $item->tgl_mulai->format('d F Y') }}</td>
                        <td class="px-6 py-4">{{ $item->tgl_selesai->format('d F Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">Tidak ada peserta aktif.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
