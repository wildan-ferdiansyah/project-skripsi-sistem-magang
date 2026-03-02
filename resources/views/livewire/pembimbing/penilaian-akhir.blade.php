<div>

    <h1 class="text-2xl text-white font-semibold mb-5">
        Penilaian Akhir Peserta
    </h1>

    {{-- Filter Peserta --}}
    <div class="my-6 flex items-center gap-4">
        <select wire:model.live="filterPeserta"
            class="bg-zinc-800 border border-gray-600 text-white rounded-lg p-2 text-sm">
            <option value="">Semua Peserta</option>
            @foreach ($pesertaList as $userId => $nama)
                <option value="{{ $userId }}">{{ $nama }}</option>
            @endforeach
        </select>
    </div>

    {{-- Tabel --}}
    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
        <table class="w-full text-sm text-left text-gray-400">

            <thead class="text-xs uppercase bg-zinc-800 text-gray-400">
                <tr>
                    <th class="px-6 py-3">Peserta</th>
                    <th class="px-6 py-3 text-center">Total</th>
                    <th class="px-6 py-3 text-center">Predikat</th>
                    <th class="px-6 py-3 text-center">Status</th>
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($peserta as $item)
                    <tr class="bg-zinc-700 border-b border-gray-600 hover:bg-zinc-800 text-white">

                        {{-- Nama Peserta --}}
                        <td class="px-6 py-4">
                            {{ $item->user->pesertaProfile->nama_lengkap }}
                        </td>

                        {{-- Total --}}
                        <td class="px-6 py-4 text-center">
                            {{ $item->penilaianAkhir->total ?? '-' }}
                        </td>

                        {{-- Predikat --}}
                        <td class="px-6 py-4 text-center font-semibold">
                            {{ $item->penilaianAkhir->predikat ?? '-' }}
                        </td>

                        {{-- Status --}}
                        <td class="px-6 py-4 text-center capitalize">
                            <span @class([
                                'px-3 py-1 rounded-full text-xs bg-slate-500 text-white' => !$item->penilaianAkhir,
                                'px-3 py-1 rounded-full text-xs bg-yellow-500 text-white' => $item->penilaianAkhir?->status === 'draft',
                                'px-3 py-1 rounded-full text-xs bg-blue-600 text-white' =>
                                    $item->penilaianAkhir?->status === 'disetujui_pembimbing',
                                'px-3 py-1 rounded-full text-xs bg-green-500 text-white' => $item->penilaianAkhir?->status === 'disahkan',
                            ])>
                                {{ $item->penilaianAkhir->status ?? 'belum dinilai' }}
                            </span>
                        </td>

                        {{-- Aksi --}}
                        <td class="px-6 py-4 text-center">
                            <button wire:click="openModal({{ $item->user_id }})" @disabled($item->penilaianAkhir?->status === 'disetujui_pembimbing' || $item->penilaianAkhir?->status === 'disahkan')
                                class="px-4 py-2 rounded-lg text-sm
                                {{ $item->penilaianAkhir?->status === 'disetujui_pembimbing' || $item->penilaianAkhir?->status === 'disahkan'
                                    ? 'bg-gray-600 cursor-not-allowed'
                                    : 'bg-blue-600 hover:bg-blue-700' }}">
                                Nilai
                            </button>
                            @if ($item->penilaianAkhir && $item->penilaianAkhir->status === 'draft')
                                <button wire:click="submitPembimbing({{ $item->penilaianAkhir->id }})"
                                    class="px-4 py-2 bg-green-600 hover:bg-green-700 rounded-lg text-white text-sm">
                                    Submit 
                                </button>
                            @endif
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-6 text-gray-400 italic">
                            Tidak ada peserta magang.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    {{-- MODAL PENILAIAN --}}
    @if ($isModal)
        <div class="fixed inset-0 flex items-center justify-center bg-black/80 z-50">
            <div class="bg-zinc-800 rounded-lg p-6 w-full max-w-lg border border-gray-700">

                <h3 class="text-lg font-semibold text-white mb-4">
                    Penilaian Akhir Peserta
                </h3>

                <form wire:submit.prevent="store" class="space-y-4">

                    {{-- Nilai Otomatis --}}
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm text-white">Presensi</label>
                            <input readonly value="{{ $nilai_presensi }}"
                                class="w-full bg-zinc-900 border border-gray-700 text-gray-300 rounded-lg p-2.5">
                        </div>
                        <div>
                            <label class="text-sm text-white">Tugas</label>
                            <input readonly value="{{ $nilai_tugas }}"
                                class="w-full bg-zinc-900 border border-gray-700 text-gray-300 rounded-lg p-2.5">
                        </div>
                    </div>

                    {{-- Nilai Manual --}}
                    <div>
                        <label class="text-sm text-white">Nilai Jurnal</label>
                        <input type="number" wire:model.live="nilai_jurnal" min="0" max="100"
                            class="w-full bg-zinc-900 border border-gray-700 text-white rounded-lg p-2.5">
                        @error('nilai_jurnal')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="text-sm text-white">Nilai Komunikasi</label>
                        <input type="number" wire:model.live="nilai_komunikasi" min="0" max="100"
                            class="w-full bg-zinc-900 border border-gray-700 text-white rounded-lg p-2.5">
                        @error('nilai_komunikasi')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="text-sm text-white">Nilai Etika</label>
                        <input type="number" wire:model.live="nilai_etika" min="0" max="100"
                            class="w-full bg-zinc-900 border border-gray-700 text-white rounded-lg p-2.5">
                        @error('nilai_etika')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Total --}}
                    <div class="border-t border-gray-600 pt-3 text-white text-sm">
                        <p>Total Nilai :
                            <span class="font-semibold">{{ $total ?? '-' }}</span>
                        </p>
                        <p>Predikat :
                            <span class="font-semibold">{{ $predikat ?? '-' }}</span>
                        </p>
                    </div>

                    {{-- Aksi --}}
                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" wire:click="closeModal"
                            class="px-5 py-2 bg-zinc-700 text-gray-300 rounded-lg hover:bg-zinc-600">
                            Batal
                        </button>

                        <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Simpan Draft
                        </button>
                    </div>

                </form>

            </div>
        </div>
    @endif

</div>
