 <form class="max-w-lg mx-auto bg-zinc-800 p-8 rounded-lg shadow-md mt-8" wire:submit.prevent="update">
     @csrf
     <h2 class="text-xl font-semibold text-white mb-6">Edit Profil Anda</h2>

     <div class="grid  grid-cols-1 gap-6">
         <div>
             <label for="nama" class="block mb-2 text-sm font-medium text-white">Email</label>
             <input type="email" id="email" name="email" wire:model="email" readonly
                 class="text-sm rounded-lg bg-zinc-800 border border-gray-700 text-gray-100 placeholder-gray-400 focus:ring-2 focus:ring-blue-500 outline-none block w-full p-2.5"
                 placeholder="Masukkan email" autocomplete="off">
         </div>
         <div>
             <label for="nama" class="block mb-2 text-sm font-medium text-white">Nama Lengkap</label>
             <input type="text" id="nama" name="nama_lengkap" wire:model="nama_lengkap" @disabled(!$bolehEditNama)
                 class="text-sm rounded-lg bg-zinc-800 border border-gray-700 text-gray-100 placeholder-gray-400 focus:ring-2 focus:ring-blue-500 outline-none block w-full p-2.5"
                 placeholder="Masukkan nama lengkap" autocomplete="off">
         </div>



         <div>
             <label for="asal_instansi" class="block mb-2 text-sm font-medium text-white">Asal Instansi</label>
             <input type="text" id="asal_instansi" name="asal_instansi" wire:model="asal_instansi" @disabled(!$bolehEditInstansi)
                 class="text-sm rounded-lg bg-zinc-800 border border-gray-700 text-gray-100 placeholder-gray-400 focus:ring-2 focus:ring-blue-500 outline-none block w-full p-2.5"
                 placeholder="Masukkan nama universitas" autocomplete="off">
         </div>

         <div>
             <label for="no_telp" class="block mb-2 text-sm font-medium text-white  ">Nomor Telepon</label>
             <input type="text" id="no_telp" name="no_telp" wire:model="no_telp" @disabled(!$bolehEditKontak)
                 class="text-sm rounded-lg bg-zinc-800 border border-gray-700 text-gray-100 placeholder-gray-400 focus:ring-2 focus:ring-blue-500 outline-none block w-full p-2.5"
                 placeholder="Masukkan nomor telepon aktif" autocomplete="off" maxlength="13">
         </div>
         <div>
             <label for="password" class="block mb-2 text-sm font-medium text-white  ">Password</label>
             <input type="password" id="password" name="password" wire:model="password" @disabled(!$bolehEditPassword)
                 class="text-sm rounded-lg bg-zinc-800 border border-gray-700 text-gray-100 placeholder-gray-400 focus:ring-2 focus:ring-blue-500 outline-none block w-full p-2.5"
                 placeholder="********  " autocomplete="off" maxlength="13">
         </div>
     </div>

     <div class="pt-6 flex justify-end">
         <button type="submit"
             class="text-white bg-yellow-500 hover:bg-yellow-600 focus:ring-4 cursor-pointer focus:ring-blue-300 font-medium rounded-lg text-sm px-6 py-2.5">
             Perbarui Profil
         </button>
     </div>
 </form>
