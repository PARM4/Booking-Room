<!-- MODAL EDIT MATA KULIAH -->
<div id="editMatkulModal"
    class="fixed inset-0 z-50 hidden bg-gray-900/60 backdrop-blur-sm flex items-center justify-center p-4">

    <div
        class="relative bg-white w-full max-w-lg rounded-2xl shadow-xl border border-gray-100 transform scale-95 opacity-0 transition-all duration-300 dynamic-edit-matkul-content p-6">

        <!-- Header -->
        <div class="flex justify-between items-center border-b border-gray-100 pb-4 mb-5">
            <h3 class="text-sm font-black text-gray-800 uppercase tracking-wider">
                Edit Mata Kuliah
            </h3>

            <button type="button"
                onclick="closeEditMatkulModal()"
                class="text-gray-400 hover:text-gray-600">
                ✕
            </button>
        </div>

        <!-- Form -->
        <form id="editMatkulForm" method="POST" action="" class="space-y-5">

            @csrf
            @method('PUT')

            <!-- Kode Mata Kuliah -->
            <div>
                <label
                    class="block mb-2 text-xs font-bold uppercase text-gray-600">
                    Kode Mata Kuliah
                </label>

                <input
                    type="text"
                    name="kode_matkul"
                    id="edit_kode_matkul"
                    readonly
                    class="w-full px-4 py-3 bg-gray-100 border rounded-xl text-sm text-gray-600">
            </div>

            <!-- Nama Mata Kuliah -->
            <div>
                <label
                    class="block mb-2 text-xs font-bold uppercase text-gray-600">
                    Nama Mata Kuliah
                </label>

                <input
                    type="text"
                    name="nama_matkul"
                    id="edit_nama_matkul"
                    required
                    class="w-full px-4 py-3 border rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            <!-- SKS -->
            <div>
                <label
                    class="block mb-2 text-xs font-bold uppercase text-gray-600">
                    Jumlah SKS
                </label>

                <input
                    type="number"
                    name="sks"
                    id="edit_sks"
                    min="1"
                    max="6"
                    required
                    class="w-full px-4 py-3 border rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            <!-- Tombol -->
            <div class="flex justify-end gap-3 pt-4 border-t">

                <button
                    type="button"
                    onclick="closeEditMatkulModal()"
                    class="px-5 py-3 bg-gray-200 hover:bg-gray-300 rounded-xl font-semibold">
                    Batal
                </button>

                <button
                    type="submit"
                    class="px-5 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-semibold">
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>
</div>

<script>
function openEditMatkulModal(kode, nama, sks)
{
    const modal = document.getElementById('editMatkulModal');
    const content = modal.querySelector('.dynamic-edit-matkul-content');

    document.getElementById('edit_kode_matkul').value = kode;
    document.getElementById('edit_nama_matkul').value = nama;
    document.getElementById('edit_sks').value = sks;

    document.getElementById('editMatkulForm').action = 'mata-kuliah/' + kode ;
        

    modal.classList.remove('hidden');
    modal.classList.add('flex');

    setTimeout(() => {
        content.classList.remove('scale-95', 'opacity-0');
        content.classList.add('scale-100', 'opacity-100');
    }, 10);
}

function closeEditMatkulModal()
{
    const modal = document.getElementById('editMatkulModal');
    const content = modal.querySelector('.dynamic-edit-matkul-content');

    content.classList.remove('scale-100', 'opacity-100');
    content.classList.add('scale-95', 'opacity-0');

    setTimeout(() => {
        modal.classList.remove('flex');
        modal.classList.add('hidden');
    }, 150);
}
</script>

