<div x-show="showModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50" x-cloak>
    <div class="bg-white rounded-2xl w-full max-w-sm p-6 shadow-xl" @click.away="showModal = false">
        <h2 class="text-sm font-black text-gray-800 uppercase mb-4">Edit User</h2>

        <form x-bind:action="'/admin/management/users/' + userId" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Nama</label>
                <input type="text" name="name" x-model="userName"
                    class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm">
            </div>

            <div class="mb-6">
                <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Email</label>
                <input type="email" name="email" x-model="userEmail"
                    class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm">
            </div>

            <div class="flex gap-2">
                <button type="submit"
                    class="flex-1 bg-blue-600 text-white py-2 rounded-xl text-sm font-bold">Simpan</button>
                <button type="button" @click="showModal = false"
                    class="flex-1 bg-gray-100 text-gray-600 py-2 rounded-xl text-sm font-bold">Batal</button>
            </div>
        </form>
    </div>
</div>
<script>
    function openEditModal(id, name, email) {
        // 1. Ambil elemen modal
        const modal = document.getElementById('editModal');
        const form = document.getElementById('editForm');

        // 2. Isi input dengan data yang dikirim dari tombol
        document.getElementById('editName').value = name;
        document.getElementById('editEmail').value = email;

        // 3. Ubah action form secara dinamis
        form.action = '/admin/management/users/' + id;

        // 4. Tampilkan modal
        modal.classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
    }
</script>
