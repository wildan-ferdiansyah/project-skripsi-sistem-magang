<div>

    <div class="flex items-center gap-3 mb-4">

        <select wire:model.live="filterDeadline"
            class="rounded-lg text-sm bg-zinc-800 border border-gray-700 text-gray-100 p-2.5">
            <option value="">Semua Deadline</option>
            <option value="belum_deadline">Belum Deadline</option>
            <option value="lewat_deadline">Lewat Deadline</option>
            <option value="hari_ini">Deadline Hari Ini</option>
        </select>
        <select wire:model.live="filterStatus"
            class="rounded-lg text-sm bg-zinc-800 border border-gray-700 text-gray-100 p-2.5">
            <option value="0">Data Aktif</option>
            <option value="1">Data Terhapus</option>
        </select>

        <select wire:model.live="filterBulan"
            class="rounded-lg text-sm bg-zinc-800 border border-gray-700 text-gray-100 p-2.5">
            <option value="">Semua Bulan</option>
            @for ($i = 1; $i <= 12; $i++)
                <option value="{{ $i }}">{{ DateTime::createFromFormat('!m', $i)->format('F') }}</option>
            @endfor
        </select>

        <select wire:model.live="filterTahun"
            class="rounded-lg text-sm bg-zinc-800 border border-gray-700 text-gray-100 p-2.5">
            <option value="">Semua Tahun</option>
            @foreach ($tahunList as $tahun)
                <option value="{{ $tahun }}">{{ $tahun }}</option>
            @endforeach
        </select>

        <button wire:click="showCreateModal"
            class="ml-auto px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded-lg">
            Tambah Tugas
        </button>
    </div>


    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">

        <table class="w-full text-sm text-left text-gray-400">
            <thead class="text-xs uppercase bg-zinc-800 text-gray-400">
                <tr>
                    <th class="px-6 py-3">Judul</th>
                    <th class="px-6 py-3">Deskripsi</th>
                    <th class="px-6 py-3">Deadline</th>
                    <th class="px-6 py-3">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($tugas as $t)
                    <tr class="bg-zinc-700 border-b border-gray-600 text-white hover:bg-zinc-800">

                        <td class="px-6 py-4">{{ $t->judul }}</td>
                        <td class="px-6 py-4">{{ Str::limit($t->deskripsi, 70) }}</td>

                        <td class="px-6 py-4">
                            {{ $t->tgl_deadline ? $t->tgl_deadline : '-' }}
                        </td>

                        <td class="px-6 py-4 space-x-3 flex">
                            @if (is_null($t->deleted_at))
                                <button type="button" wire:click.prevent="edit({{ $t->id }})"
                                    class="font-medium text-yellow-400  hover:underline cursor-pointer"><x-heroicon-o-pencil-square
                                        class="w-6 h-6" /></button>
                                <button type="button" wire:click.prevent="confirmDelete({{ $t->id }})"
                                    class="font-medium text-rose-500 hover:underline cursor-pointer"><x-heroicon-o-trash
                                        class="w-6 h-6" /></button>
                            @else
                                <button type="button" wire:click.prevent="restore({{ $t->id }})"
                                    class="font-medium text-green-500 hover:underline cursor-pointer">
                                    <x-heroicon-o-arrow-path class="w-6 h-6" />
                                </button>
                            @endif
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-6 text-gray-300">
                            Belum ada tugas.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>


    @if ($isCreateModal)
        @include('livewire.pembimbing.create-tugas')
    @endif

    @if ($isEditModal)
        @include('livewire.pembimbing.edit-tugas')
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
                        <h3 class="mb-5 text-lg font-normal text-gray-400">Apakah anda yakin ingin menghapus tugas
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
