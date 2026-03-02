<div>
    <!-- SECTION: HOME -->
    <section class="bg-zinc-900 pt-12 pb-20 border-b border-gray-500 bg-center" id="home" >
        <div class="py-8 px-4 mx-auto max-w-screen-xl text-center lg:py-16 z-10 relative" data-aos="fade-up">
            <a href="#" data-aos="zoom-in" data-aos-delay="100"
                class="inline-flex justify-between items-center py-1 px-1 pe-4 mb-7 text-sm text-blue-700 bg-blue-100 rounded-full dark:bg-blue-900 dark:text-blue-300 hover:bg-blue-200 dark:hover:bg-blue-800">
                <span class="text-xs bg-blue-600 rounded-full text-white px-4 py-1.5 me-3">Baru</span>
                <span class="text-sm font-medium">Sistem E-Magang Kelurahan Gamer Kota Pekalongan</span>
                <svg class="w-2.5 h-2.5 ms-2 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                    fill="none" viewBox="0 0 6 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="m1 9 4-4-4-4" />
                </svg>
            </a>

            <h1 data-aos="fade-up" data-aos-delay="200"
                class="mb-4 text-4xl font-extrabold tracking-tight leading-none text-white md:text-5xl lg:text-6xl">
                Magang Kelurahan Gamer Kota Pekalongan
            </h1>

            <p data-aos="fade-up" data-aos-delay="400"
                class="mb-8 text-lg font-normal text-gray-300 lg:text-xl sm:px-16 lg:px-48">
                Saatnya belajar dari pengalaman nyata! Kami membuka kesempatan magang bagi Mahasiswa dan Siswa SMK yang
                ingin mengembangkan keterampilan, memahami alur administrasi pemerintahan, dan memberikan kontribusi
                nyata bagi masyarakat.
            </p>

            <div data-aos="zoom-in" data-aos-delay="600" class="mx-auto w-full space-x-4">
                <a href="{{ route('register') }}"
                    class="text-white  bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2">
                    Daftar Sekarang
                </a>
                {{-- <a href="https://wa.me/625225959650" target="_blank"
                    class="text-white bg-green-600 hover:bg-green-800 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm px-4 py-2">
                    Kontak Kami
                </a> --}}
            </div>
        </div>
    </section>

    <!-- SECTION: TENTANG KAMI -->
    <section class="bg-zinc-900" id="tentang-kami">
        <div class="grid max-w-screen-xl px-4 py-8 mx-auto lg:gap-8 xl:gap-0 lg:py-16 lg:grid-cols-12">
            <div class="mr-auto place-self-center lg:col-span-7" data-aos="fade-right">
                <h1
                    class="max-w-2xl mb-4 text-4xl font-extrabold tracking-tight leading-none md:text-5xl xl:text-6xl text-white">
                    Profil Instansi
                </h1>
                <p class="max-w-2xl mb-6 font-light lg:mb-8 md:text-lg lg:text-xl text-gray-400">
                    Kelurahan Gamer adalah bagian dari pemerintahan Kota Pekalongan yang melayani kebutuhan administrasi dan pelayanan publik bagi masyarakat. Kami hadir untuk membantu warga dalam keperluan seperti surat menyurat, pelayanan kependudukan, informasi wilayah, hingga kegiatan masyarakat. Dengan semangat pelayanan, kami terus berusaha menciptakan lingkungan pemerintahan yang ramah, cepat, dan mudah diakses.  
                </p>
            </div>
            <div class="lg:mt-0 lg:col-span-5 flex justify-center" data-aos="fade-left" data-aos-delay="200">
                <img src="{{ asset('images/hero-image.jpg') }}" class="rounded-lg shadow-lg" alt="mockup">
            </div>
        </div>
    </section>

    <!-- SECTION: BENEFIT -->
    <section class="bg-zinc-800" id="benefit">
        <div class="py-8 px-4 mx-auto max-w-screen-xl sm:py-16 lg:px-6">
            <div class="max-w-screen-md mb-8 lg:mb-16 " data-aos="fade-up">
                <h2 class="mb-4 text-4xl tracking-tight font-extrabold text-white">Benefit Magang</h2>
                <p class="sm:text-xl text-gray-400">
                    Peserta program magang akan mendapatkan berbagai manfaat yang mendukung pengembangan keterampilan, pengalaman kerja, dan pemahaman mengenai pelayanan publik di lingkungan pemerintahan.
                </p>
            </div>

            <div class="space-y-8 md:grid md:grid-cols-2 lg:grid-cols-3 md:gap-12 md:space-y-0">
                <div data-aos="zoom-in" data-aos-delay="100">
                    <div
                        class="flex justify-center items-center mb-4 w-10 h-10 rounded-full bg-blue-700 lg:h-12 lg:w-12">
                        <x-heroicon-o-briefcase class="w-5 h-5 text-white lg:w-6 lg:h-6" />
                    </div>
                    <h3 class="mb-2 text-xl font-bold text-white">Pengalaman Kerja Nyata</h3>
                    <p class="text-gray-400">Peserta terlibat langsung dalam kegiatan operasional kelurahan dan pelayanan administrasi masyarakat.p>
                </div>

                <div data-aos="zoom-in" data-aos-delay="300">
                    <div
                        class="flex justify-center items-center mb-4 w-10 h-10 rounded-full bg-blue-700 lg:h-12 lg:w-12">
                        <x-heroicon-o-document-text class="w-5 h-5 text-white lg:w-6 lg:h-6" />
                    </div>
                    <h3 class="mb-2 text-xl font-bold text-white">Pembelajaran Administrasi Pemerintahan</h3>
                    <p class="text-gray-400">Memahami proses surat menyurat, pelayanan kependudukan, dan tata kelola birokrasi pemerintah tingkat kelurahan.</p>
                </div>

                <div data-aos="zoom-in" data-aos-delay="500">
                    <div
                        class="flex justify-center items-center mb-4 w-10 h-10 rounded-full bg-blue-700 lg:h-12 lg:w-12">
                        <x-heroicon-o-hand-raised class="w-5 h-5 text-white lg:w-6 lg:h-6" />
                    </div>
                    <h3 class="mb-2 text-xl font-bold text-white">Kesempatan Terlibat dalam Kegiatan Kelurahan</h3>
                    <p class="text-gray-400">Berperan dalam event kegiatan masyarakat, dokumentasi, dan pelayanan publik.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION: FAQ -->
    <section class="bg-zinc-900" id="faq">
        <div class="py-8 px-4 mx-auto max-w-screen-xl sm:py-16 lg:px-6">
            <h2 data-aos="fade-up" class="mb-8 text-4xl tracking-tight font-extrabold text-center text-white">
                Frequently Asked Questions
            </h2>
            <div class="grid pt-8 text-left border-t border-gray-700 md:gap-16 md:grid-cols-2">
                <div>
                    <div class="mb-10" data-aos="fade-right">
                        <h3 class="flex items-center mb-4 text-lg font-medium text-white">
                            <svg class="flex-shrink-0 mr-2 w-5 h-5 text-gray-400" fill="currentColor"
                                viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-1a1 1 0 011-1 1 1 0 100-2zm0 8a1 1 0 100-2 1 1 0 000 2z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            Bagaimana cara mendaftar program magang?
                        </h3>
                        <p class="text-gray-400">Calon peserta dapat melakukan pendaftaran melalui menu <strong>Daftar</strong> atau
                        <strong>Registrasi</strong> pada website ini, lalu mengisi data diri sesuai identitas resmi atau bisa datang langsung ke Kelurahan Gamer</p>
                    </div>

                    <div class="mb-10" data-aos="fade-right" data-aos-delay="200">
                        <h3 class="flex items-center mb-4 text-lg font-medium text-white">
                            <svg class="flex-shrink-0 mr-2 w-5 h-5 text-gray-400" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-1a1 1 0 011-1 1 1 0 100-2zm0 8a1 1 0 100-2 1 1 0 000 2z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            Apa saja syarat mengikuti magang?
                        </h3>
                        <p class="text-gray-400">Peserta wajib merupakan siswa SMK atau mahasiswa aktif, membawa surat pengantar dari sekolah/instansi, serta mengisi formulir pengajuan magang.</p>
                    </div>

                    <div class="mb-10" data-aos="fade-right" data-aos-delay="400">
                        <h3 class="flex items-center mb-4 text-lg font-medium text-white">
                            <svg class="flex-shrink-0 mr-2 w-5 h-5 text-gray-400" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-1a1 1 0 011-1 1 1 0 100-2zm0 8a1 1 0 100-2 1 1 0 000 2z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            Apakah magang dilakukan full offline?
                        </h3>
                        <p class="text-gray-400">Kegiatan magang dilaksanakan secara <strong>offline</strong> di kantor kelurahan, kecuali ada kebijakan khusus terkait kondisi tertentu.</p>
                    </div>
                </div>

                <div>
                    <div class="mb-10" data-aos="fade-left">
                        <h3 class="flex items-center mb-4 text-lg font-medium text-white">
                            <svg class="flex-shrink-0 mr-2 w-5 h-5 text-gray-400" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-1a1 1 0 011-1 1 1 0 100-2zm0 8a1 1 0 100-2 1 1 0 000 2z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            Apakah magang ini berbayar atau gratis?
                        </h3>
                        <p class="text-gray-400">Magang ini tidak dipungut biaya (gratis). Namun peserta wajib mengikuti aturan dan peraturan Kelurahan selama kegiatan berlangsung.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


</div>
