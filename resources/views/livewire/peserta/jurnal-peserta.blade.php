<div>
    <h1 class="text-2xl text-white font-semibold">Jurnal Harian</h1>
    {{-- Tombol Tambah --}}
    <div class="flex items-center justify-end my-6">
        <button type="button" wire:click="openModal"
            class="text-white bg-blue-700 hover:bg-blue-800 cursor-pointer focus:ring-2 focus:ring-blue-300 font-medium rounded-lg text-sm px-6 py-2.5">
            Tambah Jurnal
        </button>
    </div>

    {{-- TABEL --}}
    <div class="relative overflow-x-auto shadow-md sm:rounded-lg mt-4">
        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">

            <thead class="text-xs uppercase bg-zinc-800 text-gray-400">
                <tr>
                    <th class="px-6 py-3">Tanggal</th>
                    <th class="px-6 py-3">Kegiatan</th>
                    <th class="px-6 py-3 text-center">Status</th>
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($jurnal as $item)
                    <tr class="bg-zinc-700 border-b border-gray-200 hover:bg-zinc-800 text-white text-xs">

                        <td class="px-6 py-4">
                            {{ $item->tgl_jurnal->format('d F Y') }}
                        </td>

                        <td class="px-6 py-4">
                            {{ Str::limit($item->kegiatan, 60) }}
                        </td>

                        <td class="px-6 py-4 text-center capitalize">
                            <span @class([
                                'font-semibold',
                                'text-yellow-400' => $item->approval_status === 'pending',
                                'text-green-400' => $item->approval_status === 'approved',
                                'text-red-500' => $item->approval_status === 'rejected',
                            ])>
                                {{ $item->approval_status }}
                            </span>
                        </td>

                        <td class="px-6 py-4 text-center">
                            @if ($item->approval_status !== 'approved')
                                <button type="button" wire:click="openEdit({{ $item->id }})"
                                    class="text-yellow-400 hover:underline cursor-pointer">
                                    <x-heroicon-o-pencil-square class="w-5 h-5 inline" />
                                </button>
                            @else
                                <span class="text-gray-400 text-xs">Tidak bisa diubah</span>
                            @endif
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-6 text-white">
                            Belum ada jurnal harian.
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

    @if ($showModal)
        <div
            class="overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 flex justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] bg-black/80">

            <div class="relative p-4 w-full max-w-xl max-h-full">
                <div class="relative bg-zinc-800 rounded-lg shadow border border-gray-700">

                    {{-- Header --}}
                    <div class="flex items-center justify-between p-4 border-b border-gray-700">
                        <h3 class="text-lg font-semibold text-white">
                            {{ $editMode ? 'Edit Jurnal' : 'Tambah Jurnal' }}
                        </h3>

                        <button wire:click="closeModal"
                            class="text-gray-400 hover:text-white hover:bg-zinc-700 rounded-lg w-8 h-8 flex items-center justify-center">
                            ✕
                        </button>
                    </div>

                    {{-- Form --}}
                    <form wire:submit.prevent="store" class="p-6 space-y-4">

                        <div>
                            <label class="block mb-2 text-sm font-medium text-white">
                                Kegiatan Hari Ini
                            </label>

                            <textarea wire:model="kegiatan" rows="5"
                                class="w-full bg-zinc-900 border border-gray-700 text-gray-100 rounded-lg p-3 text-sm"></textarea>

                            @error('kegiatan')
                                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="pt-4 flex justify-end gap-3">
                            <button type="button" wire:click="closeModal"
                                class="text-gray-300 bg-zinc-700 hover:bg-zinc-600 rounded-lg text-sm px-6 py-2 cursor-pointer">
                                Batal
                            </button>

                            <button type="submit"
                                class="text-white bg-blue-600 hover:bg-blue-700 rounded-lg text-sm px-6 py-2 cursor-pointer">
                                Simpan Jurnal
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    @endif

</div>
