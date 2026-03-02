@if ($detailModal)
    <div class="fixed inset-0 bg-black/80 flex items-center justify-center z-50">

        <div class="bg-zinc-800 w-full max-w-2xl rounded-lg shadow border border-gray-700 p-6">

            <h3 class="text-lg text-white font-semibold mb-4">Detail Tugas Peserta</h3>

            <div class="space-y-4 text-gray-200 text-sm">

                <p><strong>Peserta:</strong> {{ $submission->user->pesertaProfile->nama_lengkap }}</p>

                <p><strong>Tugas:</strong> {{ $submission->tugas->judul }}</p>

                <p><strong>Deskripsi Tugas:</strong><br>{{ $submission->tugas->deskripsi }}</p>

                <p><strong>Status Submission:</strong>
                    <span
                        class="capitalize
                        @if ($submission->status == 'dikirim') text-yellow-400
                        @elseif($submission->status == 'revisi') text-red-400
                        @elseif($submission->status == 'diterima') text-green-400 @endif
                    ">
                        {{ $submission->status }}
                    </span>
                </p>

                <p><strong>File Submission:</strong>
                    <a href="{{ Storage::url($submission->file_submission) }}" target="_blank"
                        class="text-blue-400 underline">
                        Download File
                    </a>
                </p>

                @if ($submission->catatan)
                    <p>
                        <strong>Catatan Sebelumnya:</strong><br>
                        <span class="text-red-300 italic">{{ $submission->catatan }}</span>
                    </p>
                @endif


                {{-- FORM PENILAIAN --}}
                <div class="border-t border-gray-700 pt-3">

                    <label class="block text-sm text-white mb-1">Nilai (0 - 100)</label>
                    <input type="number" wire:model="nilai"
                        class="bg-zinc-900 border border-gray-700 text-gray-100 p-2 rounded w-full">
                    @error('nilai')
                        <p class="text-red-400 text-xs">{{ $message }}</p>
                    @enderror

                    <label class="block text-sm text-white mt-3 mb-1">Catatan (Opsional / Wajib untuk revisi)</label>
                    <textarea wire:model="catatan" rows="3"
                        class="bg-zinc-900 border border-gray-700 text-gray-100 p-2 rounded w-full"></textarea>
                    @error('catatan')
                        <p class="text-red-400 text-xs">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div class="flex justify-end mt-6 gap-3">

                <button wire:click="closeDetail"
                    class="px-5 py-2 bg-zinc-700 hover:bg-zinc-600 text-gray-200 rounded-lg cursor-pointer">
                    Tutup
                </button>

                <button wire:click="kirimRevisi"
                    class="px-5 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg cursor-pointer">
                    Kirim Revisi
                </button>

                <button wire:click="beriNilai"
                    class="px-5 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg cursor-pointer">
                    Simpan Nilai
                </button>

            </div>

        </div>

    </div>
@endif
