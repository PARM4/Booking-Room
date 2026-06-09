<button type="button"
    onclick="openEditRoomModal('{{ $room->name_room }}', '{{ $room->name_room }}', '{{ $room->type }}', '{{ $room->kapasitas }}', '{{ $room->status }}')"
    class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-50 border border-gray-200 hover:bg-gray-100 text-gray-600 hover:text-blue-600 hover:border-blue-200 rounded-xl text-xs font-bold tracking-wide transition shadow-xs">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
    </svg>
    <span>EDIT</span>
</button>

<div id="editRoomModal"
    class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/40 backdrop-blur-xs flex items-center justify-center p-4 transition-all duration-300">
    
    <div class="relative bg-white w-full max-w-md rounded-3xl shadow-xl border border-slate-100 transform scale-95 opacity-0 transition-all duration-300 dynamic-edit-content overflow-hidden">
        
        <div class="h-2 w-full bg-gradient-to-r from-blue-600 to-indigo-600"></div>

        <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
            <div>
                <h3 class="text-sm font-black text-slate-800 uppercase tracking-wider">Ubah Data Fasilitas</h3>
                <p class="text-[11px] text-slate-400 mt-0.5">Perbarui informasi nama, jenis, kapasitas, atau status operasional ruangan.</p>
            </div>
            <button type="button" onclick="closeEditRoomModal()" class="p-1.5 rounded-xl hover:bg-slate-200 text-slate-400 hover:text-slate-600 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form id="editRoomForm" method="POST">
            @csrf
            @method('PUT')

            <div class="p-6 space-y-4">
                <div>
    <label for="edit_name_room" class="block text-[10px] font-black uppercase text-slate-400 tracking-wider mb-1.5">Nama Ruangan (Tidak dapat diubah)</label>
    <div class="relative">
        <!-- Ditambahkan readonly dan bg-slate-100 -->
        <input type="text" name="name_room" id="edit_name_room" readonly required
            class="block w-full rounded-xl border-slate-200/80 bg-slate-100 text-slate-500 text-xs font-semibold px-4 py-2.5 cursor-not-allowed outline-none">
    </div>
</div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="edit_type" class="block text-[10px] font-black uppercase text-slate-400 tracking-wider mb-1.5">Tipe Ruangan</label>
                        <select name="type" id="edit_type" required
                            class="block w-full rounded-xl border-slate-200/80 bg-slate-50/50 text-slate-800 text-xs font-semibold px-3 py-2.5 focus:border-blue-600 focus:ring-blue-600/20 transition">
                            <option value="Kelas">Kelas</option>
                            <option value="Lab">Lab</option>
                        </select>
                    </div>

                    <div>
                        <label for="edit_kapasitas" class="block text-[10px] font-black uppercase text-slate-400 tracking-wider mb-1.5">Kapasitas (Kursi)</label>
                        <input type="number" name="kapasitas" id="edit_kapasitas" required min="1"
                            class="block w-full rounded-xl border-slate-200/80 bg-slate-50/50 text-slate-800 text-xs font-semibold px-4 py-2.5 focus:border-blue-600 focus:ring-blue-600/20 transition">
                    </div>
                </div>

                <div>
                    <label for="edit_status" class="block text-[10px] font-black uppercase text-slate-400 tracking-wider mb-1.5">Status Kondisi</label>
                    <select name="status" id="edit_status" required
                        class="block w-full rounded-xl border-slate-200/80 bg-slate-50/50 text-slate-800 text-xs font-semibold px-3 py-2.5 focus:border-blue-600 focus:ring-blue-600/20 transition">
                        <option value="Tersedia">🟢 Tersedia </option>
                        <option value="Perbaikan">🔴 Perbaikan </option>
                    </select>
                </div>
            </div>

            <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-2 rounded-b-3xl">
                <button type="button" onclick="closeEditRoomModal()"
                    class="px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-100 text-slate-600 text-xs font-bold uppercase tracking-wider rounded-xl transition">
                    Batal
                </button>
                <button type="submit"
                    class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-black uppercase tracking-wider rounded-xl shadow-xs hover:shadow-md transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditRoomModal(id, name, type, kapasitas, status) {
        const modal = document.getElementById('editRoomModal');
        const content = modal.querySelector('.dynamic-edit-content');
        const form = document.getElementById('editRoomForm');
        
        console.log("Mengubah Ruangan:", id); 
        
        let baseUrl = "{{ route('staf.room.update', 'TEMPORARY_PLACEHOLDER') }}";
        form.action = baseUrl.replace('TEMPORARY_PLACEHOLDER', encodeURIComponent(id));
        
        document.getElementById('edit_name_room').value = name;
        document.getElementById('edit_type').value = type;
        document.getElementById('edit_kapasitas').value = kapasitas;
        document.getElementById('edit_status').value = status;
        
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        setTimeout(() => {
            content.classList.remove('scale-95', 'opacity-0');
            content.classList.add('scale-100', 'opacity-100');
        }, 10);
    }

    function closeEditRoomModal() {
        const modal = document.getElementById('editRoomModal');
        const content = modal.querySelector('.dynamic-edit-content');

        content.classList.remove('scale-100', 'opacity-100');
        content.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }, 300);
    }
</script>