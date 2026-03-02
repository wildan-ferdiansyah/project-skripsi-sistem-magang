<button data-drawer-target="default-sidebar" data-drawer-toggle="default-sidebar" aria-controls="default-sidebar"
    type="button"
    class="inline-flex items-center p-2 mt-2 ms-3 text-sm text-gray-500 rounded-lg sm:hidden
           hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200
           dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600">
    <span class="sr-only">Open sidebar</span>
    <svg class="w-6 h-6" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
        <path clip-rule="evenodd" fill-rule="evenodd"
            d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z">
        </path>
    </svg>
</button>

<aside id="default-sidebar"
    class="fixed top-0 left-0 z-40 w-64 h-screen transition-transform
           -translate-x-full sm:translate-x-0"
    aria-label="Sidebar">

    <div class="h-full px-3 py-4 overflow-y-auto bg-zinc-900 border-r border-zinc-700">

        <a href="{{ route('peserta-home') }}" class="flex items-center ps-2.5 mb-6">
            <span class="self-center text-xl font-semibold text-white uppercase">
                E-Magang
            </span>
        </a>

        <ul class="space-y-2 font-medium">

            <li>
                <a href="{{ route('peserta-home') }}"
                    class="flex items-center p-2 rounded-lg group
                    {{ Route::is('peserta-home') ? 'bg-blue-700 text-white' : 'text-white hover:bg-blue-800' }}">
                    <x-heroicon-o-home class="w-6 h-6" />
                    <span class="ms-3">Dashboard</span>
                </a>
            </li>

            <li>
                <a href="{{ route('peserta-profil') }}"
                    class="flex items-center p-2 rounded-lg group
                    {{ Route::is('peserta-profil') ? 'bg-blue-700 text-white' : 'text-white hover:bg-blue-800' }}">
                    <x-heroicon-o-user class="w-6 h-6" />
                    <span class="ms-3">Kelola Profil</span>
                </a>
            </li>

            <li>
                <a href="{{ route('peserta-pengajuan') }}"
                    class="flex items-center p-2 rounded-lg group
                    {{ Route::is('peserta-pengajuan') ? 'bg-blue-700 text-white' : 'text-white hover:bg-blue-800' }}">
                    <x-heroicon-o-clock class="w-6 h-6" />
                    <span class="ms-3">Pengajuan Magang</span>
                </a>
            </li>

            @if (auth()->user()->isPeriodeAktif())
                <p class="text-sm text-gray-400 mt-6 mb-2">Fitur Utama</p>

                <li>
                    <a href="{{ route('peserta-presensi') }}"
                        class="flex items-center p-2 rounded-lg group
                        {{ Route::is('peserta-presensi') ? 'bg-blue-700 text-white' : 'text-white hover:bg-blue-800' }}">
                        <x-heroicon-o-calendar-days class="w-6 h-6" />
                        <span class="ms-3">Presensi Sakit/Izin</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('peserta-jurnal') }}"
                        class="flex items-center p-2 rounded-lg group
                        {{ Route::is('peserta-jurnal') ? 'bg-blue-700 text-white' : 'text-white hover:bg-blue-800' }}">
                        <x-heroicon-o-book-open class="w-6 h-6" />
                        <span class="ms-3">Catat Jurnal</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('peserta-tugas-submission') }}"
                        class="flex items-center p-2 rounded-lg group
                        {{ Route::is('peserta-tugas-submission') ? 'bg-blue-700 text-white' : 'text-white hover:bg-blue-800' }}">
                        <x-heroicon-o-bookmark class="w-6 h-6" />
                        <span class="ms-3">Pengumpulan Tugas</span>
                    </a>
                </li>
            @endif

            @if (auth()->user()->hasPengajuanAktif())
                <p class="text-sm text-gray-400 mt-6 mb-2">Rekap Data</p>

                <li>
                    <a href="{{ route('peserta-riwayat-presensi') }}"
                        class="flex items-center p-2 rounded-lg group
                        {{ Route::is('peserta-riwayat-presensi') ? 'bg-blue-700 text-white' : 'text-white hover:bg-blue-800' }}">
                        <x-heroicon-o-clipboard-document-check class="w-6 h-6" />
                        <span class="ms-3">Cetak Riwayat Presensi</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('peserta-riwayat-jurnal') }}"
                        class="flex items-center p-2 rounded-lg group
                        {{ Route::is('peserta-riwayat-jurnal') ? 'bg-blue-700 text-white' : 'text-white hover:bg-blue-800' }}">
                        <x-heroicon-o-clipboard-document-check class="w-6 h-6" />
                        <span class="ms-3">Cetak Riwayat Jurnal</span>
                    </a>
                </li>

                @if (auth()->user()->isPeriodeSelesai())
                    <li>
                        <a href="{{ route('peserta-nilai-akhir') }}"
                            class="flex items-center p-2 rounded-lg group
                            {{ Route::is('peserta-nilai-akhir') ? 'bg-blue-700 text-white' : 'text-white hover:bg-blue-800' }}">
                            <x-heroicon-o-academic-cap class="w-6 h-6" />
                            <span class="ms-3">Cetak Nilai Akhir</span>
                        </a>
                    </li>
                @endif
            @endif

        </ul>
    </div>
</aside>
