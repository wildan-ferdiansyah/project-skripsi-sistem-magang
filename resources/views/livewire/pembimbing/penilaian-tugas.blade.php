<div>

    <h1 class="text-2xl text-white font-semibold mb-5">Penilaian Tugas Peserta</h1>
    <div class="my-6 flex items-center gap-6">
        <select wire:model.live="filterPeserta"
            class="bg-zinc-800 border border-gray-600 text-white rounded-lg p-2 text-sm">
            <option value="">Semua Peserta</option>
            @foreach ($pesertaList as $userId => $nama)
                <option value="{{ $userId }}">{{ $nama }}</option>
            @endforeach
        </select>
        <select wire:model.live="filterStatus"
            class="rounded-lg text-sm bg-zinc-800 border border-gray-700 text-gray-100 p-2.5">
            <option value="">Semua Status</option>
            <option value="diserahkan">Diserahkan</option>
            <option value="revisi">Revisi</option>
            <option value="diterima">Diterima</option>
        </select>


        <select wire:model.live="filterTugas"
            class="bg-zinc-800 border border-gray-600 text-white rounded-lg p-2 text-sm">
            <option value="">Semua Tugas</option>
            @foreach ($tugasList as $tugasId => $judul)
                <option value="{{ $tugasId }}">{{ $judul }}</option>
            @endforeach
        </select>

    </div>

    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
        <table class="w-full text-sm text-left text-gray-400">

            <thead class="text-xs uppercase bg-zinc-800 text-gray-400">
                <tr>
                    <th class="px-6 py-3">Peserta</th>
                    <th class="px-6 py-3">Judul Tugas</th>
                    <th class="px-6 py-3">Submission</th>
                    <th class="px-6 py-3 text-center">Status</th>
                    <th class="px-6 py-3 text-center">Nilai</th>
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($submissions as $item)
                    <tr class="bg-zinc-700 border-b border-gray-600 hover:bg-zinc-800 text-white">

                        <td class="px-6 py-4">
                            {{ $item->user->pesertaProfile->nama_lengkap }}
                        </td>

                        <td class="px-6 py-4">{{ $item->tugas->judul ?? 'Terhapus' }}</td>

                        <td class="px-6 py-4">
                            @if ($item->file_submission)
                                <a href="{{ Storage::url($item->file_submission) }}" target="_blank"
                                    class="text-blue-400 underline hover:text-blue-300 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    File
                                </a>
                            @endif

                            @if ($item->deskripsi_pengerjaan)
                                <span class="text-green-400 flex items-center gap-1 mt-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    Deskripsi
                                </span>
                            @endif

                            @if (!$item->file_submission && !$item->deskripsi_pengerjaan)
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>

                        <td class="px-6 py-4 text-center capitalize">
                            <span @class([
                                'px-3 py-1 rounded-full text-xs bg-yellow-500 text-white' => $item->status === 'diserahkan',
                                'px-3 py-1 rounded-full text-xs bg-red-500 text-white' => $item->status === 'revisi',
                                'px-3 py-1 rounded-full text-xs bg-green-500 text-white' => $item->status === 'diterima',
                            ])>
                                {{ $item->status }}
                            </span>
                        </td>

                        <td class="px-6 py-4 text-center">
                            {{ $item->nilai ?? '-' }}
                        </td>

                        <td class="px-6 py-4 text-center">
                            <button wire:click="openModal({{ $item->id }})"
                                class="px-4 py-2 bg-blue-600 hover:bg-blue-700 rounded-lg text-white cursor-pointer text-sm">
                                Nilai
                            </button>
                            <button wire:click="openDetail({{ $item->id }})"
                                class="bg-gray-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-gray-700 ml-2">
                                Detail
                            </button>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-6 text-gray-300">
                            Belum ada submission tugas.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    {{-- Modal Penilaian --}}
    @if ($isModal)
        <div class="fixed inset-0 flex items-center justify-center bg-black/80 z-50">
            <div class="bg-zinc-800 rounded-lg p-6 w-full max-w-lg border border-gray-700">

                <h3 class="text-lg font-semibold text-white mb-4">Penilaian Tugas</h3>

                <form wire:submit.prevent="store" class="space-y-4">

                    {{-- Status --}}
                    <div>
                        <label class="block text-sm text-white mb-2">Status <span class="text-red-400">*</span></label>
                        <select wire:model.live="status"
                            class="w-full bg-zinc-900 border border-gray-700 text-gray-100 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 outline-none">
                            <option value="">Pilih Status</option>
                            <option value="diterima">Diterima</option>
                            <option value="revisi">Revisi</option>
                        </select>

                        @error('status')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Nilai - Only show when status is 'diterima' --}}
                    @if ($status === 'diterima')
                        <div>
                            <label class="block text-sm text-white mb-2">Nilai (0-100) <span
                                    class="text-red-400">*</span></label>
                            <input type="number" wire:model="nilai" min="0" max="100"
                                class="w-full bg-zinc-900 border border-gray-700 text-gray-100 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 outline-none"
                                placeholder="Masukkan nilai 0-100">

                            @error('nilai')
                                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    @endif

                    {{-- Catatan --}}
                    <div>
                        <label class="block text-sm text-white mb-2">
                            Catatan
                            @if ($status === 'revisi')
                                <span class="text-red-400">*</span>
                            @else
                                <span class="text-gray-400">(Opsional)</span>
                            @endif
                        </label>
                        <textarea wire:model="catatan" rows="4"
                            class="w-full bg-zinc-900 border border-gray-700 text-gray-100 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 outline-none"
                            placeholder="{{ $status === 'revisi' ? 'Berikan catatan revisi untuk peserta...' : 'Catatan tambahan (opsional)...' }}"></textarea>

                        @error('catatan')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" wire:click="closeModal"
                            class="px-5 py-2 bg-zinc-700 text-gray-300 rounded-lg hover:bg-zinc-600 cursor-pointer">
                            Batal
                        </button>

                        <button type="submit"
                            class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 cursor-pointer">
                            Simpan Penilaian
                        </button>
                    </div>

                </form>

            </div>
        </div>
    @endif

    {{-- Modal Detail --}}
    @if ($detailModal)
        <div class="fixed inset-0 bg-black/80 flex items-center justify-center z-50 overflow-y-auto">
            <div class="bg-zinc-800 w-full max-w-3xl rounded-lg p-6 border border-gray-700 m-4">

                <h2 class="text-white text-xl font-semibold mb-4">Detail Tugas Peserta</h2>

                <div class="text-gray-200 text-sm space-y-3">
                    <div class="grid grid-cols-3 gap-2">
                        <p class="font-semibold">Nama Peserta:</p>
                        <p class="col-span-2">{{ $detail['nama_lengkap'] }}</p>
                    </div>

                    <div class="grid grid-cols-3 gap-2">
                        <p class="font-semibold">Judul Tugas:</p>
                        <p class="col-span-2">{{ $detail['judul'] }}</p>
                    </div>

                    <div class="grid grid-cols-3 gap-2">
                        <p class="font-semibold">Deskripsi Tugas:</p>
                        <p class="col-span-2">{{ $detail['deskripsi'] }}</p>
                    </div>

                    <div class="grid grid-cols-3 gap-2">
                        <p class="font-semibold">Deadline:</p>
                        <p class="col-span-2">
                            {{ $detail['tgl_deadline'] ? date('d-m-Y', strtotime($detail['tgl_deadline'])) : '-' }}</p>
                    </div>

                    <div class="grid grid-cols-3 gap-2">
                        <p class="font-semibold">Tanggal Submit:</p>
                        <p class="col-span-2">{{ $detail['tgl_submit'] ?? '-' }}</p>
                    </div>

                    <div class="grid grid-cols-3 gap-2">
                        <p class="font-semibold">Status:</p>
                        <p class="col-span-2">
                            <span @class([
                                'capitalize',
                                'text-yellow-400' => $detail['status'] === 'diserahkan',
                                'text-red-400' => $detail['status'] === 'revisi',
                                'text-green-400' => $detail['status'] === 'diterima',
                            ])>
                                {{ $detail['status'] }}
                            </span>
                        </p>
                    </div>

                    <hr class="border-gray-600 my-4">

                    <h3 class="text-white font-semibold text-base mb-2">Submission Peserta</h3>

                    @if ($detail['file_submission'])
                        <div class="grid grid-cols-3 gap-2">
                            <p class="font-semibold">File:</p>
                            <p class="col-span-2">
                                <a href="{{ Storage::url($detail['file_submission']) }}" target="_blank"
                                    class="text-blue-400 underline hover:text-blue-300 inline-flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    Download File
                                </a>
                            </p>
                        </div>
                    @endif

                    @if ($detail['deskripsi_pengerjaan'])
                        <div class="grid grid-cols-3 gap-2">
                            <p class="font-semibold">Deskripsi Pengerjaan:</p>
                            <div class="col-span-2 bg-zinc-900 p-3 rounded-lg border border-gray-700">
                                <p class="whitespace-pre-line text-gray-100">{{ $detail['deskripsi_pengerjaan'] }}</p>
                            </div>
                        </div>
                    @endif

                    @if (!$detail['file_submission'] && !$detail['deskripsi_pengerjaan'])
                        <p class="text-gray-400 italic">Tidak ada file atau deskripsi yang disubmit</p>
                    @endif

                    <hr class="border-gray-600 my-4">

                    @if ($detail['nilai'])
                        <div class="grid grid-cols-3 gap-2">
                            <p class="font-semibold">Nilai:</p>
                            <p class="col-span-2 text-green-400 font-semibold text-lg">{{ $detail['nilai'] }}</p>
                        </div>
                    @endif

                    @if ($detail['catatan'])
                        <div class="grid grid-cols-3 gap-2">
                            <p class="font-semibold">Catatan Pembimbing:</p>
                            <div class="col-span-2 bg-red-900/20 p-3 rounded-lg border border-red-700">
                                <p class="text-red-300 italic">{{ $detail['catatan'] }}</p>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="flex justify-end mt-6">
                    <button wire:click="closeDetail"
                        class="px-5 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg cursor-pointer">
                        Tutup
                    </button>
                </div>

            </div>
        </div>
    @endif

</div>
