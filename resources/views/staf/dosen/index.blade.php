<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="text-xl font-black text-gray-800 uppercase tracking-tight">Data Dosen</h2>
                    <p class="text-[11px] text-gray-400 font-medium">Kelola database dosen</p>
                </div>
                <a href="{{ route('dosen.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl text-[11px] font-black uppercase transition">+ Tambah Dosen</a>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <table class="w-full text-left text-[11px]">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-6 py-4 font-black text-gray-400 uppercase">Nama Dosen</th>
                            <th class="px-6 py-4 font-black text-gray-400 uppercase">Jenis Induk</th>
                            <th class="px-6 py-4 font-black text-gray-400 uppercase">Nomor Induk</th>
                            <th class="px-6 py-4 font-black text-gray-400 uppercase text-right">Opsi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($dosens as $dosen)
                        <tr class="hover:bg-gray-50/50">
                            <td class="px-6 py-4 font-bold text-gray-700">{{ $dosen->nama_dosen }}</td>
                            <td class="px-6 py-4 text-gray-500 font-bold uppercase">{{ $dosen->jenis_induk }}</td>
                            <td class="px-6 py-4 text-gray-600 font-mono">{{ $dosen->nomor_induk }}</td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('dosen.edit', $dosen->id) }}" class="text-blue-500 font-bold mr-2">EDIT</a>
                                <form action="{{ route('dosen.destroy', $dosen->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-500 font-bold">HAPUS</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>