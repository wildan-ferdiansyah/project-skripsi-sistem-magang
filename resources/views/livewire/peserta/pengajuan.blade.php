<div>
    <div class="flex items-center justify-end my-6">
        <button type="button" wire:click="showCreateModal"
            class="text-white bg-blue-700 hover:bg-blue-800 cursor-pointer focus:ring-2 focus:ring-blue-300 font-medium rounded-lg text-sm px-6 py-2.5">
            Tambah Pengajuan
        </button>
    </div>
    <div class="relative overflow-x-auto shadow-md  sm:rounded-lg mt-4">
        <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
            <thead class="text-xs uppercase bg-zinc-800 text-gray-400">
                <tr>
                    <th scope="col" class="px-6 py-3">
                        Surat Pengantar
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
                        Status
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Tanggal Diterima
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Keterangan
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
                        <th scope="row"
                            class="px-6 py-4 font-medium text-blue-500 underline whitespace-nowrap hover:underline">
                            <a href="{{ Storage::url($item->surat_pengantar) }}" target="_blank">
                                Surat Pengantar
                            </a>
                        </th>
                        <td class="px-6 py-4">
                            {{ $item->tgl_pengajuan->format('d F Y') ?? '-' }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $item->tgl_mulai->format('d F Y') ?? '-' }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $item->tgl_selesai->format('d F Y') ?? '-' }}
                        </td>
                        <td class="px-6 py-4 capitalize">
                            <span @class([
                                'font-semibold',
                                'text-yellow-400' => $item->status == 'menunggu',
                                'text-teal-400' => $item->status == 'verifikasi',
                                'text-green-400' => $item->status == 'diterima',
                                'text-red-500' => $item->status == 'ditolak',
                            ])>
                                {{ $item->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            {{ optional($item->tgl_diterima)->format('d F Y') ?? '-' }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $item->keterangan ?? '-' }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $item->unit ? $item->unit->nama_unit : '-' }}
                        </td>

                        <td class="px-6 py-4">
                            @if ($item->disetujui_at)
                                <a href="{{ Storage::url($item->surat_balasan) }}" class="text-blue-400 underline"
                                    target="_blank">
                                    Download
                                </a>
                            @else
                                <span class="">Belum tersedia</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 space-x-1 flex">
                            <button type="button" wire:click.prevent="edit({{ $item->id }})"
                                class="font-medium text-yellow-400  hover:underline cursor-pointer"><x-heroicon-o-pencil-square
                                    class="w-6 h-6" /></button>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="13" class="text-center py-6 text-white">
                            Belum ada pengajuan magang anda.
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>




    @if ($isCreateModal)
        @include('livewire.peserta.create-pengajuan')
    @endif
    @if ($isEditModal)
        @include('livewire.peserta.edit-pengajuan')
    @endif




</div>
