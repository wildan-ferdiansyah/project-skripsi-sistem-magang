<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    {{-- Peserta --}}
    <div class="bg-zinc-800 rounded-xl p-6 shadow">
        <h3 class="text-sm text-gray-400">Total Peserta</h3>
        <p class="text-3xl font-bold text-white mt-2">{{ $totalPeserta }}</p>
    </div>

    <div class="bg-yellow-600/20 rounded-xl p-6 shadow">
        <h3 class="text-sm text-yellow-300">Belum Dinilai</h3>
        <p class="text-3xl font-bold text-yellow-400 mt-2">{{ $belumDinilai }}</p>
    </div>

    <div class="bg-green-600/20 rounded-xl p-6 shadow">
        <h3 class="text-sm text-green-300">Penilaian Disahkan</h3>
        <p class="text-3xl font-bold text-green-400 mt-2">{{ $sudahDisahkan }}</p>
    </div>

    {{-- Tugas --}}
    <div class="bg-blue-600/20 rounded-xl p-6 shadow">
        <h3 class="text-sm text-blue-300">Total Tugas Masuk</h3>
        <p class="text-3xl font-bold text-blue-400 mt-2">{{ $totalTugas }}</p>
    </div>

    <div class="bg-red-600/20 rounded-xl p-6 shadow">
        <h3 class="text-sm text-red-300">Tugas Belum Dinilai</h3>
        <p class="text-3xl font-bold text-red-400 mt-2">{{ $tugasBelumDinilai }}</p>
    </div>

    

</div>
