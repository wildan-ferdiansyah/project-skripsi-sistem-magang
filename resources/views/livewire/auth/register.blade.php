<section class="min-h-screen flex items-center justify-center bg-zinc-900 px-6 py-12">
    <div
        class="max-w-9xl w-full bg-zinc-800 backdrop-blur-md rounded-2xl shadow-2xl flex flex-col md:flex-row overflow-hidden">

        <div
            class="md:w-[700px] md:flex items-center hidden justify-center flex-col gap-4 bg-gradient-to-br from-blue-700 to-blue-900 p-8">
            <img src="{{ asset('images/logo-kelurahan.png') }}" alt="illustration" class="w-48 animate-float">
            <div class="text-center">
                <h1 class="text-white font-semibold">Pemerintah Kota Pekalongan</h1>
                <h1 class="text-slate-200 font-semibold">Kelurahan Gamer</h1>
            </div>
        </div>

        <div class="md:w-1/2 p-8 flex flex-col justify-center mx-auto text-white">
            <h2 class="text-3xl font-bold mb-4 text-center">Registrasi Magang</h2>
            <p class="text-gray-300 text-center mb-6">Isi data diri anda untuk mengikuti program magang kami</p>
            @if (session('success'))
                <div class="flex items-center p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400"
                    role="alert">
                    <svg class="shrink-0 inline w-4 h-4 me-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                        fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
                    </svg>
                    <span class="sr-only">Info</span>
                    <div class="ms-3 text-sm font-medium">
                        {{ session('success') }}
                    </div>
                </div>
            @endif
            <form class="space-y-4" wire:submit="register">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" id="nama_lengkap" wire:model="nama_lengkap" placeholder="Budi Santoso"
                            autocomplete="off"
                            class="w-full p-3 rounded-lg bg-gray-800/60 border border-gray-600 focus:ring-2 focus:ring-blue-400 outline-none">
                        @error('nama_lengkap')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Jurusan</label>
                        <input type="text" name="jurusan" id="jurusan" wire:model="jurusan" placeholder="Teknik Informatika"
                            autocomplete="off"
                            class="w-full p-3 rounded-lg bg-gray-800/60 border border-gray-600 focus:ring-2 focus:ring-blue-400 outline-none">
                        @error('jurusan')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Asal Instansi</label>
                        <input type="text" name="asal_instansi" id="asal_instansi" wire:model="asal_instansi"
                            placeholder="Universitas Indonesia" autocomplete="off"
                            class="w-full p-3 rounded-lg bg-gray-800/60 border border-gray-600 focus:ring-2 focus:ring-blue-400 outline-none">
                        @error('asal_instansi')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>


                    <div>
                        <label class="block text-sm font-medium mb-1">No Telepon</label>
                        <input type="tel" name="no_telp" id="no_telp" wire:model="no_telp"
                            placeholder="08123456789" autocomplete="off" maxlength="13"
                            class="w-full p-3 rounded-lg bg-gray-800/60 border border-gray-600 focus:ring-2 focus:ring-blue-400 outline-none">
                        @error('no_telp')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>


                    <div>
                        <label class="block text-sm font-medium mb-1">Email</label>
                        <input type="email" name="email" id="email" wire:model="email"
                            placeholder="budi@gmail.com" autocomplete="off"
                            class="w-full p-3 rounded-lg bg-gray-800/60 border border-gray-600 focus:ring-2 focus:ring-blue-400 outline-none">
                        @error('email')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-sm text-green-600 mt-1">Mohon masukkan email aktif</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Password</label>
                        <input type="password" name="password" id="password" wire:model="password"
                            placeholder="••••••••" autocomplete="off"
                            class="w-full p-3 rounded-lg bg-gray-800/60 border border-gray-600 focus:ring-2 focus:ring-blue-400 outline-none">
                        @error('password')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <button type="submit"
                    class="w-full bg-blue-700 hover:bg-blue-800 transition-all duration-300 cursor-pointer py-3 rounded-lg font-semibold">Daftar
                    Sekarang</button>
                <p class="text-sm text-gray-400 mt-3 text-center">Sudah punya akun? <a href="{{ route('login') }}"
                        class="text-blue-500 hover:underline">Login</a>
                </p>
            </form>
        </div>

    </div>
</section>
