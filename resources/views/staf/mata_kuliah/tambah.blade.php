<x-app-layout>
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
    <div class="py-6">
        <div class="max-w-xl mx-auto">
            <div class="bg-white p-8 rounded-2xl border border-gray-100 shadow-sm">
                <h2 class="text-xl font-black text-gray-800 uppercase mb-6">Tambah Mata Kuliah</h2>
                
                <form action="{{ route('staf.matkul.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="text-[10px] font-black text-gray-400 uppercase">Kode Matkul</label>
                        <input type="text" name="kode_matkul" class="w-full px-4 py-2 border rounded-xl" required>
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-gray-400 uppercase">Nama Mata Kuliah</label>
                        <input type="text" name="nama_matkul" class="w-full px-4 py-2 border rounded-xl" required>
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-gray-400 uppercase">SKS</label>
                        <input type="number" name="sks" class="w-full px-4 py-2 border rounded-xl" required>
                    </div>
                    <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-xl font-black uppercase">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>