<div
    class="overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 flex justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full bg-black/80">
    <div class="relative p-4 w-full max-w-5xl max-h-full">
        <!-- Modal content -->
        <div class="relative bg-zinc-800 rounded-lg shadow">
            <!-- Modal header -->
            <div class="flex items-center justify-between p-4 border-b border-gray-700 rounded-t">
                <h3 class="text-lg font-semibold text-white">
                    Edit Petugas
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
                <div class="grid md:grid-cols-2 grid-cols-1 gap-6">
                    <div>
                        <label for="email" class="block mb-2 text-sm font-medium text-white">Email</label>
                        <input type="email" id="email" wire:model="email"
                            class="text-sm rounded-lg bg-zinc-800 border border-gray-700 text-gray-100 placeholder-gray-400 
                                   focus:ring-2 focus:ring-blue-500 outline-none block w-full p-2.5"
                            placeholder="lurah@gmail.com" autocomplete="off">
                        @error('email')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="password" class="block mb-2 text-sm font-medium text-white">Password</label>
                        <input type="password" id="password" wire:model="password"
                            class="text-sm rounded-lg bg-zinc-800 border border-gray-700 text-gray-100 placeholder-gray-400 
                                   focus:ring-2 focus:ring-blue-500 outline-none block w-full p-2.5"
                            placeholder="*********">
                        @error('password')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="nip" class="block mb-2 text-sm font-medium text-white">NIP</label>
                        <input type="text" id="nip" wire:model="nip"
                            class="text-sm rounded-lg bg-zinc-800 border border-gray-700 text-gray-100 placeholder-gray-400 
                                   focus:ring-2 focus:ring-blue-500 outline-none block w-full p-2.5"
                            placeholder="Masukkan NIP" autocomplete="off">
                        @error('nip')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="nama_lengkap" class="block mb-2 text-sm font-medium text-white">Nama Lengkap</label>
                        <input type="text" id="nama_lengkap" wire:model="nama_lengkap"
                            class="text-sm rounded-lg bg-zinc-800 border border-gray-700 text-gray-100 placeholder-gray-400 
                                   focus:ring-2 focus:ring-blue-500 outline-none block w-full p-2.5"
                            placeholder="Masukkan Nama Lengkap" autocomplete="off">
                        @error('nama_lengkap')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="jabatan" class="block mb-2 text-sm font-medium text-white">Jabatan</label>
                        <input type="text" id="jabatan" wire:model="jabatan"
                            class="text-sm rounded-lg bg-zinc-800 border border-gray-700 text-gray-100 placeholder-gray-400 
                                   focus:ring-2 focus:ring-blue-500 outline-none block w-full p-2.5"
                            placeholder="Masukkan Jabatan" autocomplete="off">
                        @error('jabatan')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="ttd" class="block mb-2 text-sm font-medium text-white">Tanda Tangan
                            Lurah
                        </label>
                        {{-- <p class="text-sm text-yellow-400 ">Jika masih menggunakan file yang lama, tidak perlu upload file lagi</p> --}}
                        <input type="file" id="ttd" wire:model="ttd" accept="image/png"
                            class="block w-full text-sm text-gray-100 border border-gray-700 rounded-lg cursor-pointer bg-zinc-800 focus:outline-none">
                        @error('ttd')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="role" class="block mb-2 text-sm font-medium text-white">Role</label>
                        <select " wire:model.live="role" id="role"
                            class="text-sm rounded-lg bg-zinc-800 border border-gray-700 text-gray-100 placeholder-gray-400 
                                   focus:ring-2 focus:ring-blue-500 outline-none block w-full p-2.5">
                            <option value="">Pilih Role</option>
                            <option value="sekretariat">Sekretariat</option>
                            <option value="pembimbing">Pembimbing Unit</option>
                            <option value="lurah">Lurah</option>

                        </select>
                    </div>
                    {{-- <div>
                        <label for="is_active" class="block mb-2 text-sm font-medium text-white">Status</label>
                        <select " wire:model.live="is_active" id="is_active"
                            class="text-sm rounded-lg bg-zinc-800 border border-gray-700 text-gray-100 placeholder-gray-400 
                                   focus:ring-2 focus:ring-blue-500 outline-none block w-full p-2.5">
                            <option value="">Pilih Status</option>
                            <option value="1">Aktif</option>
                            <option value="0">Tidak Aktif</option>
                        </select>
                    </div> --}}
                    
                     @if ($role === 'pembimbing')
                            <div class="">
                                <label for="unit" class="block mb-2 text-sm font-medium text-white">Pilih
                                    Unit</label>
                                <select id="unit" wire:model="unit_id"
                                    class="text-sm rounded-lg bg-zinc-800 border border-gray-700 text-gray-100 
                                      focus:ring-2 focus:ring-blue-500 outline-none block w-full p-2.5">
                                    <option value="">Pilih Unit</option>
                                    @foreach ($units as $unit)
                                        <option value="{{ $unit->id }}">{{ $unit->nama_unit }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @endif

                    </div>

                    <div class="pt-6 flex justify-end gap-3">
                        <button type="button" data-modal-hide="editModal" wire:click="hideModal"
                            class="text-gray-300 bg-zinc-700 cursor-pointer hover:bg-zinc-600 focus:ring-4 focus:ring-gray-500 font-medium rounded-lg text-sm px-6 py-2.5">
                            Batal
                        </button>
                        <button type="submit"
                            class="text-white bg-yellow-500 cursor-pointer hover:bg-yellow-600 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-6 py-2.5">
                            Simpan Perubahan
                        </button>
                    </div>
            </form>
        </div>
    </div>
</div>
