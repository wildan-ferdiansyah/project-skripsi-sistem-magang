<div>
    <h1 class="text-2xl text-white font-semibold mb-6">Tugas Peserta</h1>

    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
        <table class="w-full text-sm text-left text-gray-400">

            <thead class="text-xs uppercase bg-zinc-800 text-gray-400">
                <tr>
                    <th class="px-6 py-3">Judul</th>
                    <th class="px-6 py-3">Deadline</th>
                    <th class="px-6 py-3 text-center">Status</th>
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($tugas as $item)
                    @php
                        $sub = $submission->where('tugas_id', $item->id)->first();
                    @endphp

                    <tr class="bg-zinc-700 border-b border-gray-600 hover:bg-zinc-800 text-white">

                        <td class="px-6 py-4">{{ $item->judul }}</td>

                        <td class="px-6 py-4">
                            {{ $item->tgl_deadline ? date('d F Y', strtotime($item->tgl_deadline)) : '-' }}
                        </td>

                        <td class="px-6 py-4 text-center capitalize">
                            <span @class([
                                'text-yellow-400' => $sub?->status === 'diserahkan',
                                'text-red-400' => $sub?->status === 'revisi',
                                'text-green-400' => $sub?->status === 'diterima',
                                'text-gray-400' => !$sub,
                            ])>
                                {{ $sub->status ?? 'Belum Upload' }}
                            </span>

                            @if ($sub && $sub->catatan)
                                <p class="text-xs text-red-300 mt-1 italic">
                                    Catatan: {{ $sub->catatan }}
                                </p>
                            @endif
                        </td>

                        <td class="px-6 py-4 text-center">
                            <button wire:click="showDetail({{ $item->id }})"
                                class="text-white bg-gray-600 hover:bg-gray-700 cursor-pointer px-4 py-2 rounded-lg text-sm">
                                Detail
                            </button>

                            @if (!$sub || $sub->status === 'revisi')
                                <button wire:click="openModal({{ $item->id }})"
                                    class="text-white bg-blue-600 hover:bg-blue-700 cursor-pointer px-4 py-2 rounded-lg text-sm ml-2">
                                    {{ $sub ? 'Serahkan Revisi' : 'Serahkan' }}
                                </button>
                            @endif
                        </td>

                    </tr>

                @empty
                    <tr>
                        <td colspan="4" class="text-center py-6 text-gray-300">
                            Belum ada tugas dari pembimbing.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    {{-- Modal Upload --}}
    @if ($showModal)
        <div wire:ignore.self
            class="overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 flex justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full bg-black/80">
            <div class="relative p-4 w-full max-w-xl max-h-full">
                <div class="relative bg-zinc-800 rounded-lg shadow">
                    <!-- Modal header -->
                    <div class="flex items-center justify-between p-4 border-b border-gray-700 rounded-t">
                        <h3 class="text-lg font-semibold text-white">
                            Upload Tugas
                        </h3>
                        <button type="button" wire:click="closeModal"
                            class="text-gray-400 bg-transparent hover:bg-zinc-700 hover:text-white rounded-lg text-sm w-8 h-8 ml-auto inline-flex justify-center items-center">
                            <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 14 14">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="m1 1 12 12M13 1 1 13" />
                            </svg>
                            <span class="sr-only">Tutup modal</span>
                        </button>
                    </div>

                    <!-- Modal body -->
                    <form wire:submit.prevent="store" class="p-6">
                        @csrf

                        <div class="mb-4 p-3 bg-blue-900/30 border border-blue-700 rounded-lg">
                            <p class="text-sm text-blue-300">
                                <strong>Catatan:</strong> Anda bisa upload file (PDF/ZIP) atau menulis deskripsi
                                pengerjaan tugas, atau keduanya.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 gap-6">
                            {{-- File Upload --}}
                            <div wire:ignore>
                                <label for="file_submission" class="block mb-2 text-sm font-medium text-white">
                                    File Upload (PDF/ZIP)
                                    <span class="text-gray-400 font-normal">(Opsional)</span>
                                </label>
                                <input type="file" id="file_submission" wire:model="file_submission"
                                    name="file_submission"
                                    class="text-sm rounded-lg bg-zinc-900 border border-gray-700 text-gray-100 placeholder-gray-400 
                                   focus:ring-2 focus:ring-blue-500 outline-none block w-full p-2.5"
                                    autocomplete="off">
                                @error('file_submission')
                                    <p class="text-sm text-red-400 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="deskripsi_pengerjaan" class="block mb-2 text-sm font-medium text-white">
                                    Deskripsi Pengerjaan Tugas
                                    <span class="text-gray-400 font-normal">(Opsional)</span>
                                </label>
                                <textarea id="deskripsi_pengerjaan" wire:model="deskripsi_pengerjaan" rows="5"
                                    class="text-sm rounded-lg bg-zinc-900 border border-gray-700 text-gray-100 placeholder-gray-400 
                                   focus:ring-2 focus:ring-blue-500 outline-none block w-full p-2.5"
                                    placeholder="Jelaskan tugas yang telah Anda kerjakan di tempat magang..."></textarea>
                                <p class="text-xs text-gray-400 mt-1">Maksimal 1000 karakter</p>
                                @error('deskripsi_pengerjaan')
                                    <p class="text-sm text-red-400 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            @error('submission')
                                <p class="text-sm text-red-400 -mt-3">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="pt-6 flex justify-end gap-3">
                            <button type="button" wire:click="closeModal"
                                class="text-gray-300 bg-zinc-700 cursor-pointer hover:bg-zinc-600 focus:ring-4 focus:ring-gray-500 font-medium rounded-lg text-sm px-6 py-2.5">
                                Batal
                            </button>
                            <button type="submit"
                                class="text-white bg-blue-600 cursor-pointer hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-6 py-2.5">
                                Serahkan Tugas
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    @if ($detailModal)
        <div wire:ignore.self class="fixed inset-0 bg-black/80 flex items-center justify-center z-50">
            <div class="bg-zinc-800 w-full max-w-2xl rounded-lg shadow border border-gray-700 p-6">

                <h3 class="text-lg text-white font-semibold mb-4">Detail Tugas</h3>

                <div class="space-y-3 text-gray-200 text-sm">

                    <div class="grid grid-cols-3 gap-2">
                        <p class="font-semibold">Judul:</p>
                        <p class="col-span-2">{{ $detail['judul'] }}</p>
                    </div>

                    <div class="grid grid-cols-3 gap-2">
                        <p class="font-semibold">Deskripsi:</p>
                        <p class="col-span-2">{{ $detail['deskripsi'] }}</p>
                    </div>

                    <div class="grid grid-cols-3 gap-2">
                        <p class="font-semibold">Deadline:</p>
                        <p class="col-span-2">
                            {{ $detail['deadline'] ? date('d F Y', strtotime($detail['deadline'])) : '-' }}</p>
                    </div>

                    <div class="grid grid-cols-3 gap-2">
                        <p class="font-semibold">Tanggal Submit:</p>
                        <p class="col-span-2">{{ $detail['tgl_submit'] ?? '-' }}</p>
                    </div>

                    <div class="grid grid-cols-3 gap-2">
                        <p class="font-semibold">Status:</p>
                        <p class="col-span-2">
                            <span
                                class="capitalize 
                                @if ($detail['status'] == 'diserahkan') text-yellow-400
                                @elseif($detail['status'] == 'revisi') text-red-400
                                @elseif($detail['status'] == 'diterima') text-green-400
                                @else text-gray-400 @endif">
                                {{ $detail['status'] }}
                            </span>
                        </p>
                    </div>  

                    @if ($detail['file_submission'])
                        <div class="grid grid-cols-3 gap-2">
                            <p class="font-semibold">File:</p>
                            <p class="col-span-2">
                                <a href="{{ Storage::url($detail['file_submission']) }}" target="_blank"
                                    class="text-blue-400 underline hover:text-blue-300">Download File</a>
                            </p>
                        </div>
                    @endif

                    @if ($detail['deskripsi_pengerjaan'])
                        <div class="grid grid-cols-3 gap-2">
                            <p class="font-semibold">Deskripsi Pengerjaan:</p>
                            <p class="col-span-2 whitespace-pre-line">{{ $detail['deskripsi_pengerjaan'] }}</p>
                        </div>
                    @endif

                    @if ($detail['catatan'])
                        <div class="grid grid-cols-3 gap-2">
                            <p class="font-semibold">Catatan Pembimbing:</p>
                            <p class="col-span-2 text-red-300 italic">{{ $detail['catatan'] }}</p>
                        </div>
                    @endif

                    @if ($detail['nilai'])
                        <div class="grid grid-cols-3 gap-2">
                            <p class="font-semibold">Nilai:</p>
                            <p class="col-span-2 text-green-400 font-semibold">{{ $detail['nilai'] }}</p>
                        </div>
                    @endif

                </div>

                <div class="flex justify-end mt-5">
                    <button wire:click="closeDetail"
                        class="px-5 py-2 bg-zinc-700 hover:bg-zinc-600 text-gray-200 rounded-lg cursor-pointer">
                        Tutup
                    </button>
                </div>

            </div>
        </div>
    @endif

</div>
