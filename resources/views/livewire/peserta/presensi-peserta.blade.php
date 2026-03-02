<div class="space-y-6">

    <h1 class="text-2xl font-semibold text-white">Presensi Sakit/Izin</h1>

    <form wire:submit.prevent="ajukanPresensi"
        class="bg-zinc-800 p-6 rounded-lg max-w-lg shadow-md border border-zinc-700 space-y-5">

        <div>
            <label class="text-white text-sm">Status Presensi</label>
            <select wire:model="status"
                class="w-full mt-1 bg-zinc-800 border border-gray-700 text-gray-200 rounded-lg p-2.5">
                <option value="">-- Pilih Status --</option>
                <option value="izin">Izin</option>
                <option value="sakit">Sakit</option>
            </select>
            @error('status') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="text-white text-sm">
                Upload Bukti (PDF/JPG)
                <span class="text-red-400">(Wajib saat sakit/izin)</span>
            </label>

            <input type="file" wire:model="surat_pendukung"
                class="block w-full mt-1 text-sm text-gray-300 bg-zinc-900 border border-gray-700 rounded-lg">

            @error('surat_pendukung')
                <span class="text-red-400 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label class="text-white text-sm">Keterangan</label>
            <textarea wire:model="keterangan" rows="3"
                class="w-full bg-zinc-800 border border-gray-700 text-gray-200 rounded-lg p-2.5"></textarea>
            @error('keterangan') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
        </div>

        <button type="submit"
            class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm cursor-pointer">
            Ajukan Presensi
        </button>
    </form>
</div>
