<x-app-layout>
    <x-slot name="header">Daftar Ruangan</x-slot>

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl font-black text-gray-800 tracking-tight uppercase text-xs">
                Inventaris & Status Ruangan
            </h2>
            <p class="text-[11px] text-gray-400 font-medium mt-0.5">
                Pantau ketersediaan kapasitas ruang kelas, laboratorium, dan aula secara real-time
            </p>
        </div>

    </div>

    <div x-data="{ openModal: false, defaultRoomId: '' }">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5 mb-6">
            @forelse($rooms as $room)
                <div
                    class="bg-white border border-gray-200/60 rounded-2xl p-5 shadow-sm flex flex-col justify-between hover:border-blue-400 hover:shadow-md transition duration-200 group">
                    <div>
                        <div class="flex justify-between items-center mb-3">
                            <span
                                class="text-[9px] font-black px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 uppercase tracking-wider">
                                {{ $room->type ?? '--' }}
                            </span>

                            @php
                                $isOccupiedRightNow = $room
                                    ->bookings()
                                    ->where('status', 'confirmed')
                                    ->whereRaw('NOW() BETWEEN start_time AND end_time')
                                    ->exists();
                            @endphp

                            @if ($isOccupiedRightNow)
                                <span class="text-[10px] font-bold text-red-500 flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500 inline-block"></span>
                                    <span>Sedang Digunakan</span>
                                </span>
                            @else
                                <span class="text-[10px] font-bold text-green-500 flex items-center gap-1.5">
                                    <span
                                        class="w-1.5 h-1.5 rounded-full bg-green-500 inline-block animate-pulse"></span>
                                    <span>{{ $room->status ?? '--' }}</span>
                                </span>
                            @endif
                        </div>

                        <h3
                            class="text-sm font-black text-gray-800 tracking-tight group-hover:text-blue-600 transition line-clamp-1">
                            {{ $room->name_room }}
                        </h3>

                        <div class="mt-1.5 flex">
                            <div
                                class="text-[10px] bg-slate-50 text-slate-500 font-semibold px-2 py-1 rounded-md inline-flex items-center gap-1.5 border border-slate-100">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5 text-slate-400">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                                </svg>
                                <span>Kapasitas: <span class="text-slate-700 font-black">{{ $room->kapasitas ?? '-' }}
                                        Kursi</span></span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3.5 pt-2.5 border-t border-gray-50 flex items-center gap-1.5">
                        @if (Auth::user()->role == 'admin' || Auth::user()->role == 'staff')
                            <a href="{{ route('rooms.edit', $room->id) }}"
                                class="flex-1 text-center py-2 bg-gray-50 hover:bg-gray-100 border border-gray-200 text-gray-600 text-xs font-bold rounded-xl transition">
                                Edit Ruang
                            </a>
                            <form action="{{ route('rooms.destroy', $room->id) }}" method="POST" class="inline"
                                onsubmit="return confirm('Hapus ruangan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="p-2 bg-red-50 hover:bg-red-100 border border-red-100 rounded-xl text-red-600 transition flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="m14.74 9-.34 12m-4.72 0-.34-12M9.25 12.5h5.5M12 3v1.5M3.75 6h16.5M4.5 6l1.242 14.167A2.25 2.25 0 0 0 8.002 22h7.996a2.25 2.25 0 0 0 2.26-1.833L19.5 6M8.25 6h7.5M10.5 6V4.5a1.5 1.5 0 0 1 1.5-1.5h1.5a1.5 1.5 0 0 1 1.5 1.5V6" />
                                    </svg>
                                </button>
                            </form>
                        @else
                            <a href="{{ route('booking.ruangan', $room->name_room) }}"
                                class="block w-full text-center px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-black uppercase tracking-tight rounded-xl shadow-sm transition">
                                Booking Ruangan
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white border border-gray-200/60 rounded-2xl p-12 text-center">
                    <div
                        class="w-12 h-12 bg-gray-50 text-gray-400 rounded-2xl flex items-center justify-center mx-auto mb-3 border border-gray-100">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.602 10.602z" />
                        </svg>
                    </div>
                    <h4 class="text-xs font-black text-gray-700 uppercase tracking-wider">Ruangan Tidak Ditemukan</h4>
                    <p class="text-[11px] text-gray-400 font-medium mt-1">
                        Gunakan kata kunci lain atau bersihkan filter tipe ruangan.
                    </p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
