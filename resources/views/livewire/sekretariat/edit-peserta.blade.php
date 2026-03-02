<div
    class="overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 flex justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full bg-black/80">
    <div class="relative p-4 w-full max-w-xl max-h-full">
        <!-- Modal content -->
        <div class="relative bg-zinc-800 rounded-lg shadow">
            <!-- Modal header -->
            <div class="flex items-center justify-between p-4 border-b border-gray-700 rounded-t">
                <h3 class="text-lg font-semibold text-white">
                    Edit Peserta Magang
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
            <form wire:submit.prevent="update" class="p-6">
                @csrf
                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label for="nama" class="block mb-2 text-sm font-medium text-white">Nama Lengkap</label>
                        <input type="text" id="nama" wire:model="nama" autocomplete="off"
                            class="text-sm rounded-lg bg-zinc-800 border border-gray-700 text-gray-100 placeholder-gray-400 
                                   focus:ring-2 focus:ring-blue-500 outline-none block w-full p-2.5">
                    </div>
                    <div>
                        <label for="nim" class="block mb-2 text-sm font-medium text-white">NIM</label>
                        <input type="text" id="nim" wire:model="nim" autocomplete="off"
                            class="text-sm rounded-lg bg-zinc-800 border border-gray-700 text-gray-100 placeholder-gray-400 
                                   focus:ring-2 focus:ring-blue-500 outline-none block w-full p-2.5">
                    </div>

                    <div>
                        <label for="universitas" class="block mb-2 text-sm font-medium text-white">Universitas</label>
                        <input type="text" id="universitas" wire:model="universitas" autocomplete="off"
                            class="text-sm rounded-lg bg-zinc-800 border border-gray-700 text-gray-100 placeholder-gray-400 
                                   focus:ring-2 focus:ring-blue-500 outline-none block w-full p-2.5">
                    </div>

                    <div>
                        <label for="no_telpon" class="block mb-2 text-sm font-medium text-white">Nomor Telepon</label>
                        <input type="text" id="no_telpon" wire:model="no_telpon" autocomplete="off"
                            class="text-sm rounded-lg bg-zinc-800 border border-gray-700 text-gray-100 placeholder-gray-400 
                                   focus:ring-2 focus:ring-blue-500 outline-none block w-full p-2.5"
                            maxlength="13">
                    </div>
                    <div>
                        <label for="is_active" class="block mb-2 text-sm font-medium text-white">Status</label>
                        <select name="is_active" wire:model="is_active" id="is_active"
                            class="text-sm rounded-lg bg-zinc-800 border border-gray-700 text-gray-100 placeholder-gray-400 
                                   focus:ring-2 focus:ring-blue-500 outline-none block w-full p-2.5">
                            <option selected>Pilih Status</option>
                            <option value="1">Aktif</option>
                            <option value="0">Tidak Aktif</option>

                        </select>
                    </div>
                </div>

                <div class="pt-6 flex justify-end gap-3">
                    <button type="button" wire:click="hideModal"
                        class="text-gray-300 bg-zinc-700 hover:bg-zinc-600 focus:ring-4 focus:ring-gray-500 font-medium rounded-lg text-sm px-6 py-2.5">
                        Batal
                    </button>
                    <button type="submit"
                        class="text-white bg-yellow-500 hover:bg-yellow-600 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-6 py-2.5">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
