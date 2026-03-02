<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'E-Magang' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="shortcut icon" href="{{ asset('images/logo-kelurahan.png') }}" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz@14..32&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

</head>

<body>
    <nav class="bg-zinc-900 fixed w-full z-20 top-0 start-0 border-b border-gray-200">
        <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4">
            <a href="#" class="flex items-center space-x-3 rtl:space-x-reverse">
                <img src="{{ asset('images/logo-kelurahan.png') }}" alt="" class="w-7">
                <span class="self-center text-lg font-semibold whitespace-nowrap text-white uppercase">Kelurahan Gamer</span>
            </a>
            <div class="flex md:order-2 space-x-3 md:space-x-0 rtl:space-x-reverse">
                <button type="button"
                    class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 cursor-pointer focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-8 py-2 text-center">
                    <a href="{{ route('login') }}" class="flex items-center justify-center gap-2">
                        <span class="inline-block">Login</span><x-heroicon-o-arrow-right-start-on-rectangle
                            class="w-5 h-5" />
                    </a>
                </button>
                <button data-collapse-toggle="navbar-sticky" type="button"
                    class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-gray-500 rounded-lg md:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600"
                    aria-controls="navbar-sticky" aria-expanded="false">
                    <span class="sr-only">Open main menu</span>
                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 17 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M1 1h15M1 7h15M1 13h15" />
                    </svg>
                </button>
            </div>
            <div class="items-center justify-between hidden w-full md:flex md:w-auto md:order-1" id="navbar-sticky">
                <ul
                    class="flex flex-col p-4 md:p-0 mt-4 font-medium border border-zinc-800 rounded-lg bg-zinc-900 md:space-x-8 rtl:space-x-reverse md:flex-row md:mt-0 md:border-0 md:bg-zinc-900">
                    <li>
                        <a href="#home"
                            class="block py-2 px-3 text-white rounded-sm hover:bg-zinc-800 md:hover:bg-transparent md:hover:text-blue-700 md:p-0">Home</a>
                    </li>
                    <li>
                        <a href="#tentang-kami"
                            class="block py-2 px-3 text-white rounded-sm hover:bg-zinc-800 md:hover:bg-transparent md:hover:text-blue-700 md:p-0">Tentang
                            Kami</a>
                    </li>
                    <li>
                        <a href="#benefit"
                            class="block py-2 px-3 text-white rounded-sm hover:bg-zinc-800 md:hover:bg-transparent md:hover:text-blue-700 md:p-0">Benefit</a>
                    </li>
                    <li>
                        <a href="#faq"
                            class="block py-2 px-3 text-white rounded-sm hover:bg-zinc-800 md:hover:bg-transparent md:hover:text-blue-700 md:p-0">FAQ</a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    <main>
        {{ $slot }}
    </main>


    <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1500,
            once: true,
            easing: 'ease-in-out'
        });
    </script>
</body>

</html>
