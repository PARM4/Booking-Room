<x-app-layout>
    <div class="min-h-screen flex items-center justify-center bg-gray-50/50 py-12">
        <div class="w-full max-w-md">

            <div class="bg-white rounded-2xl p-6 shadow-xl border border-gray-100">
                <h2 class="text-sm font-black text-gray-800 uppercase mb-5">Tambah Pengguna Baru</h2>

                <form action="{{ route('admin.users.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Nama
                                Lengkap</label>
                            <input type="text" name="name" required
                                class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:border-blue-500 outline-none">
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Email</label>
                            <input type="email" name="email" required
                                class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:border-blue-500 outline-none">
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Peran
                                (Role)</label>
                            <select name="role"
                                class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:border-blue-500 outline-none">
                                <option value="user">USER</option>
                                <option value="staf">STAF</option>
                                <option value="admin">ADMIN</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Password</label>
                            <input type="password" name="password" required
                                class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:border-blue-500 outline-none">
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Foto
                                Profil</label>
                            <input type="file" name="photo_profile" accept="image/*"
                                class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:border-blue-500 outline-none">
                        </div>
                    </div>

                    <div class="flex gap-2 mt-6">
                        <button type="submit"
                            class="flex-1 bg-blue-600 text-white py-2 rounded-xl text-sm font-black uppercase tracking-tight hover:bg-blue-700 transition">Simpan
                            Pengguna</button>
                        <button type="button" @click="showTambahModal = false"
                            class="flex-1 bg-gray-100 text-gray-600 py-2 rounded-xl text-sm font-black uppercase tracking-tight hover:bg-gray-200 transition">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</x-app-layout>
