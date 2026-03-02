<div
    class="overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 flex justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full bg-black/80">
    <div class="relative p-4 w-full max-w-xl max-h-full">
        <!-- Modal content -->
        <div class="relative bg-zinc-800 rounded-lg shadow">
            <!-- Modal header -->
            <div class="flex items-center justify-between p-4 border-b border-gray-700 rounded-t">
                <h3 class="text-lg font-semibold text-white">
                    Tambah Pengajuan
                </h3>
                <button type="button" wire:click="hideModal"
                    class="text-gray-400 bg-transparent hover:bg-zinc-700 hover:text-white rounded-lg text-sm w-8 h-8 ml-auto inline-flex justify-center items-center"
                    data-modal-hide="editModal">
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m1 1 12 12M13 1 1 13" />
                    </svg>
                    <span class="sr-only">Tutup modal</span>
                </button>
            </div>

            <!-- Modal body -->
            <form wire:submit.prevent="store" class="p-6">
                @csrf
                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label for="surat_pengantar" class="block mb-2 text-sm font-medium text-white">Surat Pengantar
          
                        </label>
                        {{-- <p class="text-sm text-yellow-400 ">Jika masih menggunakan file yang lama, tidak perlu upload file lagi</p> --}}
                        <input type="file" id="surat_pengantar" wire:model="surat_pengantar" accept=".pdf"
                            class="block w-full text-sm text-gray-100 border border-gray-700 rounded-lg cursor-pointer bg-zinc-800 focus:outline-none">
                        @error('surat_pengantar')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="tgl_mulai" class="block mb-2 text-sm font-medium text-white">Tanggal Mulai</label>
                        <input type="date" id="tgl_mulai" wire:model="tgl_mulai" name="tgl_mulai"
                            class="text-sm rounded-lg bg-zinc-800 border border-gray-700 text-gray-100 placeholder-gray-400 
                                   focus:ring-2 focus:ring-blue-500 outline-none block w-full p-2.5"
                            placeholder="Masukkan Nama Unit" autocomplete="off">
                        @error('tgl_mulai')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="tgl_selesai" class="block mb-2 text-sm font-medium text-white">Tanggal Selesai</label>
                        <input type="date" id="tgl_selesai" wire:model="tgl_selesai" name="tgl_selesai"
                            class="text-sm rounded-lg bg-zinc-800 border border-gray-700 text-gray-100 placeholder-gray-400 
                                   focus:ring-2 focus:ring-blue-500 outline-none block w-full p-2.5"
                            placeholder="Masukkan Nama Unit" autocomplete="off">
                        @error('tgl_selesai')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <div class="pt-6 flex justify-end gap-3">
                    <button type="button" data-modal-hide="editModal" wire:click="hideModal"
                        class="text-gray-300 bg-zinc-700 cursor-pointer hover:bg-zinc-600 focus:ring-4 focus:ring-gray-500 font-medium rounded-lg text-sm px-6 py-2.5">
                        Batal
                    </button>
                    <button type="submit"
                        class="text-white bg-blue-500 cursor-pointer hover:bg-blue-600 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-6 py-2.5">
                        Simpan Pengajuan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
