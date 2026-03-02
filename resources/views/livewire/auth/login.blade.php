<section class="min-h-screen flex items-center justify-center bg-zinc-900 k px-6">
    <div class="max-w-5xl w-full bg-zinc-800 rounded-2xl shadow-2xl flex flex-col md:flex-row overflow-hidden">

        <!-- Bagian Form -->
        <div class="md:w-full p-8 sm:p-12 flex flex-col justify-center">
            <h2 class="text-3xl font-bold text-white mb-6 text-center">Login Sistem</h2>

            @if (session('error'))
                <div class="flex items-center p-4 mb-4 text-rose-800 rounded-lg bg-rose-50" role="alert">
                    <svg class="shrink-0 w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                        viewBox="0 0 20 20">
                        <path
                            d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
                    </svg>
                    <span class="ms-3 text-sm font-medium">{{ session('error') }}</span>
                </div>
            @endif

            @if (session('success'))
                <div id="alert-success"
                    class="flex items-center p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400"
                    role="alert">
                    <svg class="shrink-0 inline w-4 h-4 me-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                        fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
                    </svg>
                    <span class="ms-3 text-sm font-medium">{{ session('success') }}</span>
                </div>
            @endif

            <form wire:submit.prevent="login" class="space-y-5">
                @csrf
                <div>
                    <label for="email" class="block mb-2 text-sm font-medium text-white">Email anda</label>
                    <input type="email" name="email" id="email" wire:model="email"
                        class="w-full p-3 rounded-lg bg-zinc-800 border border-gray-700 text-gray-100 placeholder-gray-400 focus:ring-2 focus:ring-blue-500 outline-none"
                        placeholder="budi@gmail.com" autocomplete="off">
                    @error('email')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block mb-2 text-sm font-medium text-white">Password anda</label>
                    <input type="password" name="password" id="password" wire:model="password"
                        class="w-full p-3 rounded-lg bg-zinc-800 border border-gray-700 text-gray-100 placeholder-gray-400 focus:ring-2 focus:ring-blue-500 outline-none"
                        placeholder="••••••••" autocomplete="off">
                    @error('password')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                    class="w-full bg-blue-700 hover:bg-blue-800 cursor-pointer transition-all duration-300 py-3 rounded-lg font-semibold text-white shadow-lg">
                    Login ke akun anda
                </button>

                <p class="text-sm text-gray-400 text-center">
                    Belum registrasi? <a href="{{ route('register') }}" class="text-blue-500 hover:underline">Buat
                        akun</a>
                </p>
            </form>
        </div>

        <div
            class="hidden md:flex md:w-[800px] bg-gradient-to-br from-blue-700 to-blue-900 items-center flex-col gap-4 p-6 justify-center relative">
            <img src="{{ asset('images/logo-kelurahan.png') }}" alt="illustration" class="w-48 animate-float">
            <div class="text-center">
                <h1 class="text-white font-semibold">Pemerintah Kota Pekalongan</h1>
                <h1 class="text-slate-200 font-semibold">Kelurahan Gamer</h1>
            </div>
        </div>

    </div>

</section>
