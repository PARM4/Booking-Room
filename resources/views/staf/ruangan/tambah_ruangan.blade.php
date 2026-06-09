<x-app-layout>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-gray-100">
                <div class="p-8">
                    <div class="mb-6">
                        <h3 class="text-lg font-black text-gray-800 uppercase tracking-tight">Tambah Ruangan Baru</h3>
                        <p class="text-xs text-gray-400 mt-1">Masukkan detail fasilitas ruangan baru ke dalam sistem.</p>
                    </div>

                    <form action="{{ route('staf.room.store') }}" method="POST" class="space-y-6">
                        @csrf
                        
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Nama / Kode Ruangan</label>
                            <input type="text" name="name_room" required 
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold text-gray-700 focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all outline-none">
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Tipe Ruangan</label>
                                <select name="type" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold text-gray-700 focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all outline-none">
                                    <option value="Kelas">Kelas</option>
                                    <option value="Lab">Lab</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Kapasitas (Kursi)</label>
                                <input type="number" name="kapasitas" required min="1"
                                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold text-gray-700 focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all outline-none">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Status Operasional</label>
                            <select name="status" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold text-gray-700 focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all outline-none">
                                <option value="Tersedia">Tersedia</option>
                                <option value="Perbaikan">Perbaikan</option>
                            </select>
                        </div>

                        <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                            <a href="{{ route('admin.data.ruangan') }}" 
                                class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-600 text-xs font-bold uppercase rounded-xl transition">
                                Batal
                            </a>
                            <button type="submit" 
                                class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white text-xs font-black uppercase rounded-xl shadow-sm transition">
                                Simpan Ruangan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>