<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manajemen Jadwal Tetap') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50/50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-600 rounded-xl text-xs font-bold shadow-xs">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-xs mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <h3 class="text-sm font-black text-gray-800 uppercase tracking-wider">Master Jadwal Tetap Perkuliahan</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Pantau dan kelola plot pemakaian ruangan berkala berdasarkan master skedul mingguan.</p>
                </div>
                {{-- SEKARANG --}}
<a href="{{ route('staf.jadwal.tambah') }}"
    class="flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl transition shadow-xs uppercase tracking-wider">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
    </svg>
    Tambah Jadwal Tetap
</a>
            </div>

            <div class="space-y-8">
                @foreach ($urutanHari as $hari)
                    @php
                        $jadwalsHariIni = $jadwalsByHari->get($hari) ?? collect();
                    @endphp

                    <div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden">
                        <div class="bg-gray-50/75 border-b border-gray-100 px-6 py-4 flex justify-between items-center">
                            <div class="flex items-center gap-3">
                                <span class="w-2.5 h-2.5 rounded-full bg-indigo-500"></span>
                                <h4 class="text-sm font-black text-gray-800 uppercase tracking-wider">{{ $hari }}</h4>
                            </div>
                            <span class="px-2.5 py-0.5 bg-gray-200/60 text-gray-500 text-[10px] font-bold rounded-full">
                                {{ $jadwalsHariIni->count() }} Mata Kuliah
                            </span>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="border-b border-gray-100 bg-gray-50/20 text-[10px] font-bold text-gray-400 uppercase tracking-wider">
                                        <th class="px-6 py-3 w-32">Kode Matkul</th>
                                        <th class="px-6 py-3 w-56">Mata Kuliah</th>
                                        <th class="px-6 py-3 w-48">Jadwal & Waktu</th>
                                        <th class="px-6 py-3 w-44">Ruangan</th>
                                        <th class="px-6 py-3">Dosen Pengampu</th>
                                        <th class="px-6 py-3 text-center w-40">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50 text-xs font-medium text-gray-600">
                                    @forelse($jadwalsHariIni as $jadwal)
                                        <tr class="hover:bg-gray-50/30 transition">
                                            <td class="px-6 py-4 font-bold text-gray-800 tracking-wide">{{ $jadwal->kode_matkul }}</td>
                                            <td class="px-6 py-4">
                                                <div class="font-semibold text-gray-700">{{ $jadwal->mataKuliah->nama_matkul ?? 'Mata Kuliah Tidak Ditemukan' }}</div>
                                                <div class="text-[10px] text-gray-400 mt-0.5">SKS: {{ $jadwal->mataKuliah->sks ?? '-' }}</div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="flex items-center gap-1.5 text-gray-700 font-semibold">
                                                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                    {{ \Carbon\Carbon::parse($jadwal->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->end_time)->format('H:i') }} WITA
                                                </div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <span class="inline-flex items-center px-2.5 py-1 bg-indigo-50 text-indigo-600 rounded-lg text-[10px] font-bold uppercase tracking-wider">
                                                    {{ $jadwal->name_room }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4">
    <div class="font-semibold text-gray-700">
        {{ $jadwal->dosen1->nama_dosen ?? '-' }} 
        @if($jadwal->dosen2) / {{ $jadwal->dosen2->nama_dosen }} @endif
    </div>
</td>
                                            <td class="px-6 py-4 text-center">
                                                <div class="flex justify-center items-center gap-2">
                                                    <button type="button"
                                                        onclick="openEditJadwalModal(
    '{{ $jadwal->id }}',
    '{{ $jadwal->name_room }}',
    '{{ $jadwal->kelas }}',
    '{{ $jadwal->hari }}',
    '{{ $jadwal->start_time }}',
    '{{ $jadwal->end_time }}',
    '{{ $jadwal->kode_matkul }}',
    '{{ $jadwal->dosen1_id }}',
    '{{ $jadwal->dosen2_id }}'
)"
                                                        class="text-xs bg-indigo-50 text-indigo-600 px-3 py-1.5 font-bold rounded-lg hover:bg-indigo-100 transition">
                                                        EDIT
                                                    </button>

                                                    <form action="{{ route('staf.jadwal.destroy', $jadwal->id) }}" method="POST"
                                                        onsubmit="return confirm('Hapus skedul perkuliahan {{ $jadwal->kode_matkul }}?');" class="inline-block">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="px-2.5 py-1 bg-red-50 border border-red-100 hover:bg-red-100 text-red-600 rounded-lg text-[11px] font-bold transition">
                                                            HAPUS
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="px-6 py-8 text-center text-gray-400 italic text-[11px]">Tidak ada agenda perkuliahan tetap di hari {{ $hari }}.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    @include('staf.edit_jadwal')

</x-app-layout>