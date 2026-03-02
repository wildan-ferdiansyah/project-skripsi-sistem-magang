<div>
    <h1 class="text-2xl font-semibold text-white">Data Petugas</h1>
    <div class="flex justify-between items-center mt-6">
        <div class="flex items-center w-[800px] gap-2">
            <input type="text" id="default-input" wire:model.live="search"
                class="rounded-lg text-sm bg-zinc-800 border border-gray-700 text-gray-100 placeholder-gray-400  outline-none  md:w-[500px] w-full p-2.5"
                placeholder="Cari Petugas Berdasarkan NIP/Nama" autocomplete="off">
            <select wire:model.live="filterStatus"
                class="bg-zinc-800 border border-gray-700 text-gray-100 placeholder-gray-400 w-[150px]  outline-none  text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500  p-2.5 ">
                <option selected>Filter
                </option>
                <option value="1">Aktif</option>
                <option value="2">Tidak Aktif</option>
                <option value="3">Terhapus</option>
                <option value="0">Semua</option>
            </select>
        </div>
        <button type="button" wire:click="showCreateModal"
            class="text-white bg-blue-700 hover:bg-blue-800 cursor-pointer focus:ring-2 focus:ring-blue-300 font-medium rounded-lg text-sm px-6 py-2.5">
            Tambah Petugas
        </button>
    </div>



    <div class="relative overflow-x-auto shadow-md  sm:rounded-lg mt-4">
        <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
            <thead class="text-xs uppercase bg-zinc-800 text-gray-400">
                <tr>
                    <th scope="col" class="px-6 py-3">
                        Email
                    </th>
                    <th scope="col" class="px-6 py-3">
                        NIP
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Nama Lengkap
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Jabatan
                    </th>
                    <th scope="col" class="px-6 py-3">
                        TTD
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Status
                    </th>
                    <th scope="col" class="px-6 py-3">
                        <span class="">Aksi</span>
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse ($petugas as $item)
                    <tr class="bg-zinc-700 border-b  border-gray-200 hover:bg-zinc-800 text-white text-xs ">
                        <td class="px-6 py-4">
                            {{ $item->email ?? '-' }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $item->instansiProfile->nip ?? '-' }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $item->instansiProfile->nama_lengkap ?? '-' }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $item->instansiProfile->jabatan ?? '-' }}
                        </td>
                        <td class="px-6 py-4 ">
                            @if (optional($item->instansiProfile)->ttd)
                                <a href="{{ Storage::url(optional($item->instansiProfile)->ttd) }}" target="_blank"
                                    class="underline text-blue-500">
                                    TTD
                                </a>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if ($item->is_active)
                                <p class="text-green-400">Aktif</p>
                            @else
                                <p class="text-rose-400">Tidak Aktif</p>
                            @endif
                        </td>
                        <td class="px-6 py-4 space-x-1">
                            @if (is_null($item->deleted_at))
                                <button type="button" wire:click.prevent="edit({{ $item->id }})"
                                    class="font-medium text-yellow-400  hover:underline cursor-pointer"><x-heroicon-o-pencil-square
                                        class="w-6 h-6" /></button>
                                @if ($item->role != 'sekretariat')
                                    <button type="button" wire:click.prevent="confirmDelete({{ $item->id }})"
                                        class="font-medium text-rose-500 hover:underline cursor-pointer"><x-heroicon-o-trash
                                            class="w-6 h-6" /></button>
                                @endif
                            @else
                                <button type="button" wire:click.prevent="restore({{ $item->id }})"
                                    class="font-medium text-green-500 hover:underline cursor-pointer">
                                    <x-heroicon-o-arrow-path class="w-6 h-6" />
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="13" class="text-center py-6 text-white">
                            Belum ada data petugas.
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>

    @if ($isCreateModal)
        @include('livewire.sekretariat.create-petugas')
    @endif
    @if ($isEditModal)
        @include('livewire.sekretariat.edit-petugas')
    @endif

    @if ($isConfirmDeleteModal)
        <div id="confirmDeleteModal" tabindex="-1"
            class="flex overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full bg-black/80">
            <div class="relative p-4 w-full max-w-md max-h-full">
                <div class="relative bg-zinc-800 rounded-lg shadow-sm">
                    <button type="button" wire:click.prevent="hideModal"
                        class="absolute top-3 end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                    <div class="p-4 md:p-5 text-center">
                        <svg class="mx-auto mb-4 text-red-500 w-12 h-12 dark:text-gray-200" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 11V6m0 8h.01M19 10a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <h3 class="mb-5 text-lg font-normal text-gray-400">Apakah anda yakin ingin menghapus petugas
                            ini?</h3>
                        <button wire:click.prevent="delete" type="button"
                            class="text-white bg-red-600 hover:bg-red-800 cursor-pointer focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center">
                            Ya, Hapus
                        </button>
                        <button wire:click.prevent="hideModal" type="button"
                            class="py-2.5 px-5 ms-3 text-sm font-medium text-gray-900 cursor-pointer focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100  focus:z-10 focus:ring-4 focus:ring-gray-100 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">No,
                            Batal</button>
                    </div>
                </div>
            </div>
        </div>
    @endif



</div>
