<x-app-layout>
    <div class="flex-1 min-h-screen bg-gray-50/50">

        <div class="px-8 py-6 bg-white border-b border-gray-100 flex justify-between items-center">
            <div>
                <h1 class="text-xl font-bold text-gray-800 tracking-tight">DAFTAR FASILITAS RUANGAN</h1>
                <p class="text-xs text-gray-400 mt-1">
                    @if (auth()->user()->role == 'staf')
                        Mode Operator: Anda dapat menambah, mengubah, atau menghapus data ruangan sistem.
                    @else
                        Mode Administrator: Menampilkan seluruh data ruangan yang terdaftar di dalam database.
                    @endif
                </p>
            </div>

            {{-- JIKA STAF YANG LOGIN: TOMBOL TAMBAH RUANGAN --}}
            @if (auth()->user()->role == 'staf')
                <a href="{{ route('rooms.create') }}"
                    class="px-4 py-2 bg-blue-600 text-white text-xs font-bold rounded-xl hover:bg-blue-700">
                    + Tambah Ruangan
                </a>
            @endif
        </div>
        <div class="px-8 mt-6">
            @if (session('success'))
                <div
                    class="w-full p-4 bg-green-50 border border-green-200 text-green-700 text-xs font-bold rounded-xl flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div
                    class="w-full p-4 bg-red-50 border border-red-200 text-red-600 text-xs font-bold rounded-xl flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    {{ session('error') }}
                </div>
            @endif
        </div>
        <div class="p-8">
            <div class="w-full bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr
                                class="bg-gray-50/70 text-gray-500 text-xs font-bold uppercase tracking-wider border-b border-gray-100">
                                <th class="px-8 py-4">Nama Ruangan</th>
                                <th class="px-8 py-4">Jenis Ruangan</th>
                                <th class="px-8 py-4">Kapasitas</th>
                                <th class="px-8 py-4">Status</th>
                                @if (auth()->user()->role == 'staf')
                                    <th class="px-8 py-4 text-center print:hidden">Opsi Kontrol</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm text-gray-600">
                            @forelse($rooms as $room)
                                <tr class="hover:bg-gray-50/40 transition-colors">

                                    <td class="px-8 py-4 font-bold text-gray-800 tracking-wide uppercase">
                                        {{ $room->name_room ?? 'N/A' }}
                                    </td>

                                    <td class="px-8 py-4">
                                        @if ($room->type == 'Lab')
                                            <span
                                                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-purple-50 text-purple-600 border border-purple-100 tracking-wide uppercase">
                                                <span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span>
                                                LABORATORIUM
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-600 border border-blue-100 tracking-wide uppercase">
                                                <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                                {{ $room->type ?? 'Tidak Diketahui' }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-8 py-4 text-gray-600 tracking-wide">
                                        {{ $room->kapasitas }} Kursi
                                    </td>
                                    <td class="px-6 py-4">
                                        @if ($room->status == 'Tersedia')
                                            {{-- Badge Hijau untuk status tersedia --}}
                                            <span
                                                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold bg-green-50 text-green-700 border border-green-100">
                                                <span
                                                    class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>
                                                Tersedia
                                            </span>
                                        @elseif($room->status == 'Perbaikan')
                                            {{-- Badge Merah untuk status perbaikan --}}
                                            <span
                                                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold bg-red-50 text-red-700 border border-red-100">
                                                <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                                Perbaikan
                                            </span>
                                        @else
                                            {{-- Badge Default jika status tidak sesuai --}}
                                            <span
                                                class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-gray-50 text-gray-600 border border-gray-100">
                                                {{ $room->status }}
                                            </span>
                                        @endif
                                    </td>

                                    {{-- JIKA STAF YANG LOGIN: AKSI EDIT DAN HAPUS --}}
                                    @if (auth()->user()->role == 'staf')
                                        <td class="px-8 py-4 text-center print:hidden">
                                            <div class="flex items-center justify-center gap-2">

                                                @include('staf.ruangan.edit_ruangan')

                                                <form action="{{ route('staf.room.destroy', $room->name_room) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Apakah Anda yakin ingin MENGHAPUS ruangan {{ $room->name_room }} secara permanen?');"
                                                    class="inline-block">
                                                    @csrf
                                                    @method('DELETE') <button type="submit"
                                                        class="px-3 py-1 bg-red-50 border border-red-200 hover:bg-red-100 text-red-600 rounded-lg text-xs font-semibold transition">
                                                        HAPUS
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ auth()->user()->role == 'staf' ? 3 : 2 }}"
                                        class="px-8 py-16 text-center text-gray-400">
                                        <div class="flex flex-col items-center justify-center space-y-3">
                                            <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                            </svg>
                                            <div class="text-sm font-semibold text-gray-400">Belum Ada Data Ruangan
                                            </div>
                                            <div class="text-xs text-gray-300">Data ruangan laboratorium maupun teori
                                                yang terdaftar akan ditampilkan di sini.</div>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
