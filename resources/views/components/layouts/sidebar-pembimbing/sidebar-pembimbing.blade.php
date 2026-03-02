<button data-drawer-target="default-sidebar" data-drawer-toggle="default-sidebar" aria-controls="default-sidebar"
    type="button"
    class="inline-flex items-center p-2 mt-2 ms-3 text-sm text-gray-500 rounded-lg sm:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600">
    <span class="sr-only">Open sidebar</span>
    <svg class="w-6 h-6" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
        <path clip-rule="evenodd" fill-rule="evenodd"
            d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z">
        </path>
    </svg>
</button>

<aside id="default-sidebar"
    class="fixed top-0 left-0 z-40 w-64 h-screen transition-transform -translate-x-full sm:translate-x-0"
    aria-label="Sidebar">
    <div class="h-full px-3 py-4 overflow-y-auto bg-zinc-900 border-r border-zinc-700">
        <a href="{{ route('pembimbing-dashboard') }}" class="flex items-center ps-2.5 mb-5">
            {{-- <img src="https://flowbite.com/docs/images/logo.svg" class="h-6 me-3 sm:h-7" alt="Flowbite Logo" /> --}}
            <span class="self-center text-xl font-semibold whitespace-nowrap text-white uppercase">E-Magang</span>
        </a>
        <ul class="space-y-2 font-medium">
            <li>
                <a href="{{ route('pembimbing-dashboard') }}"
                    class="flex items-center p-2 {{ Route::is('pembimbing-dashboard') ? 'bg-blue-700  text-neutral-100' : 'text-white  hover:bg-blue-800 hover:text-neutral-100  ' }} rounded-lg  group">
                    <x-heroicon-o-home class="w-6 h-6" />
                    <span class="ms-3">Dashboard</span>
                </a>
            </li>
            <p class="text-sm text-gray-400 mt-6">Kelola Data</p>

            <li>
                <a href="{{ route('pembimbing-kelola-presensi') }}"
                    class="flex items-center p-2 {{ Route::is('pembimbing-kelola-presensi') ? 'bg-blue-700  text-neutral-100' : 'text-white  hover:bg-blue-800 hover:text-neutral-100 ' }} rounded-lg  group">
                    <x-heroicon-o-calendar-days class="w-6 h-6" />
                    <span class="flex-1 ms-3 whitespace-nowrap">Kelola Presensi</span>
                </a>
            </li>
            <li>
                <a href="{{ route('pembimbing-kelola-tugas') }}"
                    class="flex items-center p-2 {{ Route::is('pembimbing-kelola-tugas') ? 'bg-blue-700  text-neutral-100' : 'text-white  hover:bg-blue-800 hover:text-neutral-100 ' }} rounded-lg  group">
                    <x-heroicon-o-paper-airplane class="w-6 h-6" />
                    <span class="flex-1 ms-3 whitespace-nowrap">Kelola Tugas</span>
                </a>
            </li>
            <li>
                <a href="{{ route('pembimbing-verifikasi-jurnal') }}"
                    class="flex items-center p-2 {{ Route::is('pembimbing-verifikasi-jurnal') ? 'bg-blue-700  text-neutral-100' : 'text-white  hover:bg-blue-800 hover:text-neutral-100 ' }} rounded-lg  group">
                    <x-heroicon-o-book-open class="w-6 h-6" />
                    <span class="flex-1 ms-3 whitespace-nowrap">Verifikasi Jurnal</span>
                </a>
            </li>
            <li>
                <a href="{{ route('pembimbing-penilaian-tugas') }}"
                    class="flex items-center p-2 {{ Route::is('pembimbing-penilaian-tugas') ? 'bg-blue-700  text-neutral-100' : 'text-white  hover:bg-blue-800 hover:text-neutral-100 ' }} rounded-lg  group">
                    <x-heroicon-o-document-check class="w-6 h-6" />
                    <span class="flex-1 ms-3 whitespace-nowrap">Penilaian Tugas</span>
                </a>
            </li>
            <li>
                <a href="{{ route('pembimbing-penilaian-akhir') }}"
                    class="flex items-center p-2 {{ Route::is('pembimbing-penilaian-akhir') ? 'bg-blue-700  text-neutral-100' : 'text-white  hover:bg-blue-800 hover:text-neutral-100 ' }} rounded-lg  group">
                    <x-heroicon-o-document-check class="w-6 h-6" />
                    <span class="flex-1 ms-3 whitespace-nowrap">Penilaian Akhir</span>
                </a>
            </li>

            <p class="text-sm text-gray-400 mt-6">Laporan</p>
            <li>
                <a href="{{ route('pembimbing-rekap-presensi') }}"
                    class="flex items-center p-2 {{ Route::is('pembimbing-rekap-presensi') ? 'bg-blue-700  text-neutral-100' : 'text-white  hover:bg-blue-800 hover:text-neutral-100 ' }} rounded-lg  group">
                    <x-heroicon-o-clipboard-document-check class="w-6 h-6" />
                    <span class="flex-1 ms-3 whitespace-nowrap">Cetak Rekap Presensi</span>
                </a>
            </li>
            <li>
                <a href="{{ route('pembimbing-rekap-jurnal') }}"
                    class="flex items-center p-2 {{ Route::is('pembimbing-rekap-jurnal') ? 'bg-blue-700  text-neutral-100' : 'text-white  hover:bg-blue-800 hover:text-neutral-100 ' }} rounded-lg  group">
                    <x-heroicon-o-clipboard-document-check class="w-6 h-6" />
                    <span class="flex-1 ms-3 whitespace-nowrap">Cetak Rekap Jurnal</span>
                </a>
            </li>

        </ul>
    </div>
</aside>
