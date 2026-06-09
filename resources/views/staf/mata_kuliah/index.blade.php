<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manajemen Mata Kuliah') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50/50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div
                    class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-600 rounded-xl text-xs font-bold shadow-xs">
                    {{ session('success') }}
                </div>
            @endif

            <div
                class="bg-white rounded-2xl border border-gray-100 p-6 shadow-xs mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <h3 class="text-sm font-black text-gray-800 uppercase tracking-wider">Daftar Master Mata Kuliah</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Kelola data kurikulum, beban SKS, beserta dosen pengampu
                        perkuliahan.</p>
                </div>
                <a href="{{ route('matkul.create') }}"
                    class="flex items-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl tracking-wide uppercase transition shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Matkul Baru
                </a>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr
                                class="border-b border-gray-100 bg-gray-50/50 text-[10px] font-bold text-gray-400 uppercase tracking-wider">
                                <th class="px-6 py-4 w-36">Kode Matkul</th>
                                <th class="px-6 py-4">Nama Mata Kuliah</th>
                                <th class="px-6 py-4 w-28 text-center">Beban SKS</th>
                                <th class="px-6 py-4">Dosen Pengampu Terplot</th>
                                <th class="px-6 py-4 text-center w-40">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 text-xs font-medium text-gray-600">
                            @forelse($mata_kuliahs as $mk)
                                <tr class="hover:bg-gray-50/30 transition">
                                    <td class="px-6 py-4 font-bold text-gray-800 tracking-wide">{{ $mk->kode_matkul }}
                                    </td>
                                    <td class="px-6 py-4 font-semibold text-gray-700">{{ $mk->nama_matkul }}</td>
                                    <td class="px-6 py-4 text-center">
                                        <span
                                            class="inline-block px-2.5 py-1 bg-gray-100 text-gray-700 font-bold rounded-lg text-[10px]">
                                            {{ $mk->sks }} SKS
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex justify-center items-center gap-2">
                                            <button type="button"
                                                onclick="openEditMatkulModal(
                                                    '{{ $mk->kode_matkul }}',
                                                    '{{ $mk->nama_matkul }}',
                                                    '{{ $mk->sks }}'
                                                )"
                                                class="text-xs bg-indigo-50 text-indigo-600 px-3 py-1.5 font-bold rounded-lg hover:bg-indigo-100">
                                                EDIT
                                            </button>
                                            <form action="{{ route('matkul.destroy', $mk->kode_matkul) }}"
                                                method="POST"
                                                onsubmit="return confirm('Hapus master mata kuliah {{ $mk->nama_matkul }}? Seluruh plotting jadwal terkait ikut terhapus.');"
                                                class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="px-2.5 py-1 bg-red-50 border border-red-100 hover:bg-red-100 text-red-600 rounded-lg text-[11px] font-bold transition">
                                                    HAPUS
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-gray-400 italic text-[11px]">
                                        Belum ada data mata kuliah yang terdaftar di sistem.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
    @include('staf.mata_kuliah.edit')
</x-app-layout>
