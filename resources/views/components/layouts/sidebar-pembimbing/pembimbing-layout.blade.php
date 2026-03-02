<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'E-Magang' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="shortcut icon" href="{{ asset('images/logo-kelurahan.png') }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz@14..32&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>


</head>

<body class="bg-zinc-950">


    @include('components.layouts.sidebar-pembimbing.sidebar-pembimbing')

    <div class="p-4 sm:ml-64">
        <nav class=" border-zinc-700 bg-zinc-800 border-b-2 ">
            <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4">
                <h4 class="flex items-center space-x-3 rtl:space-x-reverse">
                    {{-- <img src="https://flowbite.com/docs/images/logo.svg" class="h-8" alt="Flowbite Logo" /> --}}
                    <span
                        class="self-center text-base font-semibold whitespace-nowrap text-white">{{ $title }}</span>
                </h4>
                <div class="flex items-center md:order-2 space-x-3 md:space-x-0 rtl:space-x-reverse">
                    <button type="button"
                        class="flex text-sm bg-gray-800 rounded-full md:me-0 focus:ring-4 focus:ring-gray-300 dark:focus:ring-gray-600 cursor-pointer"
                        id="user-menu-button" aria-expanded="false" data-dropdown-toggle="user-dropdown"
                        data-dropdown-placement="bottom">
                        <span class="sr-only">Open user menu</span>
                        <img class="w-8 h-8 rounded-full" src="{{ asset('user.png') }}" alt="user photo">
                    </button>
                    <!-- Dropdown menu -->
                    <div class="z-50 hidden my-4 text-base list-none bg-zinc-800 divide-y border border-zinc-600 divide-gray-100 rounded-lg shadow-sm "
                        id="user-dropdown">
                        @auth
                            <div class="px-4 py-3">
                                {{-- <span class="block text-sm  text-blue-400">{{ auth()->user()->nama }}</span> --}}
                                <span class="block text-sm  truncate text-slate-200">{{ auth()->user()->email }}</span>
                            </div>
                        @else
                            <span class="block text-sm  text-blue-400">Tamu</span>
                            <span class="block text-sm  truncate text-slate-200">-</span>
                        @endauth
                        <ul class="py-2" aria-labelledby="user-menu-button">
                            <li>
                                @livewire('logout')
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>

        <div class="p-4  rounded-lg ">
            {{ $slot }}
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
    <!-- jQuery (required by Toastr) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script>
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "timeOut": "4000",
        };

        @if (session('success'))
            toastr.success("{{ session('success') }}");
        @endif

        @if (session('error'))
            toastr.error("{{ session('error') }}");
        @endif

        @if (session('warning'))
            toastr.warning("{{ session('warning') }}");
        @endif

        @if (session('info'))
            toastr.info("{{ session('info') }}");
        @endif

        document.addEventListener('livewire:init', () => {
            Livewire.on('toast-success', (event) => {
                toastr.success(event.message);
            });

            Livewire.on('toast-error', (event) => {
                toastr.error(event.message);
            });

            Livewire.on('toast-warning', (event) => {
                toastr.warning(event.message);
            });

            Livewire.on('toast-info', (event) => {
                toastr.info(event.message);
            });
        });
    </script>
    @livewireScripts()
</body>

</html>
