<div
    class="overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 flex justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full bg-black/80">
    <div class="relative p-4 w-full max-w-2xl max-h-full">
        <!-- Modal content -->
        <div class="relative bg-zinc-800 rounded-lg shadow">
            <!-- Modal header -->
            <div class="flex items-center justify-between p-4 border-b border-gray-700 rounded-t">
                <h3 class="text-lg font-semibold text-white">
                    Verifikasi Pengajuan
                </h3>
                <button type="button" wire:click="hideModal"
                    class="text-gray-400 bg-transparent hover:bg-zinc-700 hover:text-white rounded-lg text-sm w-8 h-8 inline-flex justify-center items-center">
                    <svg class="w-3 h-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m1 1 12 12M13 1 1 13" />
                    </svg>
                </button>
            </div>

            <form wire:submit.prevent="update" class="p-6">
                @csrf

                <div class="grid md:grid-cols-2 grid-cols-1 gap-6">

                    <div>
                        <label for="status" class="block mb-2 text-sm font-medium text-white">Status Pengajuan</label>
                        <select id="status" wire:model.live="status"
                            class="text-sm rounded-lg bg-zinc-800 border border-gray-700 text-gray-100 block w-full p-2.5">
                            <option value="">Pilih Status</option>
                            <option value="verifikasi">Dalam Verifikasi</option>
                            <option value="ditolak">Ditolak</option>
                        </select>
                    </div>

                    @if ($status === 'verifikasi')
                    <div>
                        <label for="unit_id" class="block mb-2 text-sm font-medium text-white">Unit Penempatan</label>
                        <select id="unit_id" wire:model="unit_id"
                            class="text-sm rounded-lg bg-zinc-800 border border-gray-700 text-gray-100 block w-full p-2.5">
                            <option value="">Pilih Unit</option>
                            @foreach ($units as $unit)
                                <option value="{{ $unit->id }}">{{ $unit->nama_unit }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif

                    {{-- <div>
                        <label for="tgl_mulai" class="block mb-2 text-sm font-medium text-white">
                            Tanggal Mulai
                        </label>
                        <input type="date" id="tgl_mulai" wire:model="tgl_mulai"
                            class="text-sm rounded-lg bg-zinc-800 border border-gray-700 text-gray-100 block w-full p-2.5">
                    </div>
                    <div>
                        <label for="tgl_selesai" class="block mb-2 text-sm font-medium text-white">
                            Tanggal Selesai
                        </label>
                        <input type="date" id="tgl_selesai" wire:model="tgl_selesai"
                            class="text-sm rounded-lg bg-zinc-800 border border-gray-700 text-gray-100 block w-full p-2.5">
                    </div> --}}
                    <div>
                        <label for="tgl_diterima" class="block mb-2 text-sm font-medium text-white">
                            Tanggal Diterima
                        </label>
                        <input type="date" id="tgl_diterima" wire:model="tgl_diterima"
                            class="text-sm rounded-lg bg-zinc-800 border border-gray-700 text-gray-100 block w-full p-2.5">
                    </div>

                    <div>
                        <label for="surat_balasan" class="block mb-2 text-sm font-medium text-white">
                            Surat Balasan (PDF)
                            {{-- <span class="text-yellow-400">(Opsional)</span> --}}
                        </label>
                        <input type="file" id="surat_balasan" wire:model="surat_balasan"
                            class="block w-full text-sm text-gray-100 border border-gray-700 rounded-lg cursor-pointer bg-zinc-800 focus:outline-none">
                    </div>

                    <div>
                        <label for="keterangan" class="block mb-2 text-sm font-medium text-white">Keterangan</label>
                        <textarea id="keterangan" rows="4" wire:model="keterangan"
                            class="bg-zinc-800 border border-gray-700 text-gray-100 text-sm rounded-lg block w-full p-3.5 shadow-xs placeholder:text-gray-400"
                            placeholder="Masukkan keterangan (jika ditolak, wajib diisi)"></textarea>
                    </div>

                </div>

                <div class="pt-6 flex justify-end gap-3">
                    <button type="button" wire:click="hideModal"
                        class="text-gray-300 bg-zinc-700 cursor-pointer hover:bg-zinc-600 rounded-lg text-sm px-6 py-2.5">
                        Batal
                    </button>

                    <button type="submit"
                        class="text-white bg-yellow-500  cursor-pointer hover:bg-yellow-600 rounded-lg text-sm px-6 py-2.5">
                        Simpan Verifikasi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
