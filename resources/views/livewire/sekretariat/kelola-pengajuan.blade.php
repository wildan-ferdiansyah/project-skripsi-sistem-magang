<div>
    <h1 class="text-2xl font-semibold text-white">Data Pengajuan Magang</h1>
    <div class="flex justify-between items-center mt-6">
        <div class="flex items-center w-[800px] gap-2">
            <input type="text" id="default-input" wire:model.live="search"
                class="rounded-lg text-sm bg-zinc-800 border border-gray-700 text-gray-100 placeholder-gray-400  outline-none  md:w-[500px] w-full p-2.5"
                placeholder="Cari Peserta Berdasarkan Nama" autocomplete="off">
            <select wire:model.live="filterStatus"
                class="bg-zinc-800 border border-gray-700 text-gray-100 placeholder-gray-400 w-[150px] outline-none  text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500  p-2.5 ">
                <option disabled selected>Filter
                </option>
                <option value="menunggu">Menunggu</option>
                <option value="verifikasi">Diverifikasi</option>
                <option value="diterima">Diterima</option>
                <option value="ditolak">Ditolak</option>
                <option value="semua">Semua</option>
            </select>
        </div>

    </div>



    <div class="relative overflow-x-auto shadow-md  sm:rounded-lg mt-4">
        <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
            <thead class="text-xs uppercase bg-zinc-800 text-gray-400">
                <tr>
                    <th scope="col" class="px-6 py-3">
                        Surat Pengantar
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Nama
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Instansi
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Tanggal Pengajuan
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Tanggal Mulai
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Tanggal Selesai
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Tanggal Diterima
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Status
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Komentar
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Unit Penempatan
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Surat Balasan
                    </th>

                    <th scope="col" class="px-6 py-3">
                        <span class="">Aksi</span>
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pengajuan as $item)
                    <tr class="bg-zinc-700 border-b  border-gray-200 hover:bg-zinc-800 text-white text-xs ">
                        <th scope="row" class="px-6 py-4 font-medium text-blue-500 whitespace-nowrap underline">
                            @if ($item->surat_pengantar)
                                <a href="{{ Storage::url($item->surat_pengantar) }}" target="_blank"
                                    class="underline text-blue-500">
                                    Surat Pengantar
                                </a>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </th>
                        <td class="px-6 py-4">
                            {{ $item->user->pesertaProfile->nama_lengkap ?? '-' }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $item->user->pesertaProfile->asal_instansi ?? '-' }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $item->tgl_pengajuan->format('d F Y') ?? '-' }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $item->tgl_mulai->format('d F Y') ?? '-' }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $item->tgl_selesai->format('d F Y') ?? '-' }}
                        </td>
                        <td class="px-6 py-4">
                            {{ optional($item->tgl_diterima)->format('d F Y') ?? '-' }}

                        </td>
                        <td class="px-6 py-4">
                            @if ($item->status == 'diterima')
                                <p class="text-green-400">Diterima</p>
                            @elseif ($item->status == 'ditolak')
                                <p class="text-red-500">Ditolak</p>
                            @elseif ($item->status == 'verifikasi')
                                <p class="text-teal-400">Verifikasi</p>
                            @else
                                <p class="text-yellow-400">Menunggu</p>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            {{ $item->keterangan ?? '-' }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $item->unit->nama_unit ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-blue-500 whitespace-nowrap underline">
                            @if ($item->surat_balasan)
                                <a href="{{ Storage::url($item->surat_balasan) }}" target="_blank"
                                    class="underline text-blue-500">
                                    Surat Balasan
                                </a>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>

                        <td class="px-6 py-4 flex items-center gap-2">
                            <button type="button" wire:click.prevent="edit({{ $item->id }})"
                                class="font-medium text-yellow-400  hover:underline cursor-pointer"><x-heroicon-o-pencil-square
                                    class="w-6 h-6" /></button>
                            <button type="button" wire:click.prevent="verify({{ $item->id }})"
                                @if ($item->status === 'verifikasi' || $item->status === 'diterima') disabled @endif
                                class="font-medium px-6 py-2 rounded-md cursor-pointer
            @if ($item->status === 'verifikasi' || $item->status === 'diterima') bg-gray-500 cursor-not-allowed
            @else
                bg-teal-500 hover:bg-teal-600 text-white @endif
        ">
                                Verifikasi
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="13" class="text-center py-6 text-white">
                            Belum ada data pengajuan
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>

    @if ($isVerifyModal)
        @include('livewire.sekretariat.verify-pengajuan')
    @endif

    @if ($isEditModal)
        <div
            class="overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 flex justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full bg-black/80">
            <div class="relative p-4 w-full max-w-sm max-h-full">
                <!-- Modal content -->
                <div class="relative bg-zinc-800 rounded-lg shadow">
                    <!-- Modal header -->
                    <div class="flex items-center justify-between p-4 border-b border-gray-700 rounded-t">
                        <h3 class="text-lg font-semibold text-white">
                            Edit Pengajuan
                        </h3>
                        <button type="button" wire:click="hideEditModal"
                            class="text-gray-400 bg-transparent hover:bg-zinc-700 hover:text-white rounded-lg text-sm w-8 h-8 inline-flex justify-center items-center">
                            <svg class="w-3 h-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="m1 1 12 12M13 1 1 13" />
                            </svg>
                        </button>
                    </div>

                    <form wire:submit.prevent="updateTanggal" class="p-6">
                        @csrf

                        <div class="grid grid-cols-1 gap-6">
                            <div>
                                <label for="tgl_mulai" class="block mb-2 text-sm font-medium text-white">
                                    Tanggal Mulai
                                </label>
                                <input type="date" id="edit_tgl_mulai" wire:model="edit_tgl_mulai"
                                    class="text-sm rounded-lg bg-zinc-800 border border-gray-700 text-gray-100 block w-full p-2.5">
                            </div>
                            <div>
                                <label for="tgl_selesai" class="block mb-2 text-sm font-medium text-white">
                                    Tanggal Selesai
                                </label>
                                <input type="date" id="edit_tgl_selesai" wire:model="edit_tgl_selesai"
                                    class="text-sm rounded-lg bg-zinc-800 border border-gray-700 text-gray-100 block w-full p-2.5">
                            </div>

                        </div>

                        <div class="pt-6 flex justify-end gap-3">
                            <button type="button" wire:click="hideEditModal"
                                class="text-gray-300 bg-zinc-700 cursor-pointer hover:bg-zinc-600 rounded-lg text-sm px-6 py-2.5">
                                Batal
                            </button>

                            <button type="submit"
                                class="text-white bg-yellow-500  cursor-pointer hover:bg-yellow-600 rounded-lg text-sm px-6 py-2.5">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif


    </form>

</div>
</div>
</div>








</div>
