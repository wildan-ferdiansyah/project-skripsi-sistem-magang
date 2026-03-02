<div>
    <div class="flex justify-between items-center mt-6">
        <div class="flex items-center w-[800px] gap-2">
            <select wire:model.live="filterStatus"
                class="bg-zinc-800 border border-gray-700 text-gray-100 placeholder-gray-400 w-[200px] outline-none  text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500  p-2.5 ">
                <option disabled selected>Filter
                </option>
                <option value="verifikasi">Belum Ditandatangani</option>
                <option value="diterima">Sudah Ditandatangani</option>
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
                            {{ $item->tgl_diterima->format('d F Y') ?? '-' }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $item->keterangan ?? '-' }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $item->unit ? $item->unit->nama_unit : '-' }}
                        </td>

                        <td class="px-6 py-4">
                            @if ($item->surat_balasan)
                                <a href="{{ Storage::url($item->surat_balasan) }}" class="text-blue-400 underline"
                                    target="_blank">
                                    Surat Balasan Draft
                                </a>
                            @else
                                <span class="">Belum tersedia</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 space-x-1 flex">
                            @if ($item->status === 'verifikasi')
                                <button wire:click="sign({{ $item->id }})"
                                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-xs">
                                    Tanda Tangan
                                </button>
                            @else
                                <span class="bg-gray-400 text-white px-4 py-2 rounded-md text-xs">
                                    Selesai
                                </span>
                            @endif
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="13" class="text-center py-6 text-white">
                            Belum ada pengajuan.
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>




    {{-- @if ($isCreateModal)
        @include('livewire.peserta.create-pengajuan')
    @endif
    @if ($isEditModal)
        @include('livewire.peserta.edit-pengajuan')
    @endif --}}




</div>
