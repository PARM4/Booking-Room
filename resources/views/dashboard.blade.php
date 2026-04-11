<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    {{-- Wrapper Alpine.js untuk Modal --}}
    <div class="pt-6" x-data="{ openModal: false, roomId: '', roomName: '' }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- NOTIFIKASI --}}
            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl relative mb-4">
                    <ul class="list-disc ms-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-200 text-green-700 rounded-xl shadow-sm">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 p-4 bg-red-100 border border-red-200 text-red-700 rounded-xl shadow-sm">
                    {{ session('error') }}
                </div>
            @endif

            <!-- SECTION 1: GRID AKTIVITAS HARI INI -->
            <h3 class="text-lg font-bold mb-5 text-gray-800 flex items-center">
                <span class="relative flex h-3 w-3 mr-3">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-blue-600"></span>
                </span>
                Aktivitas Ruangan Hari Ini
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
                @php
                    $todayBookings = \App\Models\Booking::with(['room', 'user'])
                        ->whereIn('status', ['pending', 'confirmed'])
                        ->orderBy('start_time', 'asc')
                        ->take(3)
                        ->get();
                @endphp
                
                @forelse($todayBookings as $booking)
                    <div class="group relative bg-white rounded-3xl p-6 shadow-sm border border-gray-100 hover:shadow-xl hover:-translate-y-2 transition-all duration-300 overflow-hidden">
                        <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-blue-500/10 to-purple-500/10 rounded-bl-[100px] -mr-10 -mt-10 transition-transform group-hover:scale-150 duration-500"></div>

                        <div class="relative z-10">
                            <div class="flex justify-between items-center mb-6">
                                <div class="flex items-center px-3 py-1.5 bg-blue-50 rounded-xl">
                                    <svg xmlns="http://w3.org" class="h-4 w-4 text-blue-600 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span class="text-xs font-bold text-blue-700">
                                        {{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }}
                                    </span>
                                </div>
                                <span class="text-[10px] font-black text-gray-300 uppercase tracking-widest italic">Reserved</span>
                            </div>

                            <h4 class="text-2xl font-black text-gray-800 mb-1 group-hover:text-blue-600 transition-colors">
                                {{ $booking->room->name }}
                            </h4>
                            <p class="text-sm text-gray-500 font-medium mb-6">Jadwal penggunaan untuk hari ini.</p>

                            <div class="flex items-center justify-between mt-4">
                                <div class="flex items-center">
                                    {{-- Foto Profil Penanggung Jawab --}}
                                    <div class="h-10 w-10 rounded-2xl overflow-hidden shadow-lg shadow-blue-200 bg-gray-100">
                                        @if($booking->user && $booking->user->avatar)
                                            <img src="{{ asset('storage/' . $booking->user->avatar) }}" 
                                                 alt="{{ $booking->user->name }}" 
                                                 class="h-full w-full object-cover">
                                        @else
                                            <div class="h-full w-full bg-gradient-to-tr from-blue-600 to-indigo-600 flex items-center justify-center text-white">
                                                <span class="text-sm font-bold uppercase">{{ substr($booking->user->name ?? '?', 0, 1) }}</span>
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <div class="ml-3">
                                        <p class="text-[10px] font-bold text-gray-400 uppercase leading-none mb-1">Penanggung Jawab</p>
                                        <p class="text-sm font-bold text-gray-700 leading-none">{{ $booking->user->name ?? 'User' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="absolute bottom-0 left-0 w-full h-1.5 bg-gray-50">
                            <div class="h-full bg-blue-500 w-2/3 rounded-r-full"></div>
                        </div>
                    </div>
                @empty
                    @for ($i = 0; $i < 3; $i++)
                        <div class="bg-gray-50 border-2 border-dashed border-gray-200 rounded-3xl p-8 flex flex-col items-center justify-center">
                            <p class="text-sm font-bold text-gray-400 uppercase tracking-widest">Slot Tersedia</p>
                        </div>
                    @endfor
                @endforelse
            </div>

            <!-- SECTION 2: TABEL DAFTAR RUANGAN -->
            <h3 class="text-lg font-bold mb-6 text-gray-700">Daftar Ruangan Tersedia</h3>
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-2xl border border-gray-100 mb-10">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Ruangan</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Kapasitas</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Deskripsi</th>
                            <th class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @foreach(\App\Models\Room::all() as $room)
                            <tr class="hover:bg-blue-50/50 transition duration-150">
                                <td class="px-6 py-4 whitespace-nowrap font-bold text-blue-600 text-sm">{{ $room->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-700">{{ $room->capacity }} Orang</span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600 truncate max-w-xs">{{ $room->description }}</td>
                                <td class="px-6 py-4 text-right">
                                    <button @click="openModal = true; roomId = '{{ $room->id }}'; roomName = '{{ $room->name }}'"
                                        class="px-4 py-2 bg-blue-600 text-white rounded-lg text-xs font-bold uppercase hover:bg-blue-700 transition shadow-sm">
                                        Booking
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- MODAL FORM BOOKING -->
            <div x-show="openModal" 
                 class="fixed inset-0 z-50 overflow-y-auto" 
                 style="display: none;" 
                 x-cloak>
                <div class="flex items-center justify-center min-h-screen px-4 text-center sm:block sm:p-0">
                    
                    <div x-show="openModal" @click="openModal = false" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>

                    <div x-show="openModal" class="inline-block w-full max-w-md p-8 my-8 overflow-hidden text-left align-middle transition-all transform bg-white shadow-xl rounded-3xl z-10">
                        <h3 class="text-2xl font-black text-gray-800 mb-2">Booking <span x-text="roomName" class="text-blue-600"></span></h3>
                        <p class="text-sm text-gray-500 mb-6 font-medium">Silakan tentukan waktu penggunaan ruangan.</p>

                        <form method="POST" action="{{ route('bookings.store') }}">
                            @csrf
                            <input type="hidden" name="room_id" :value="roomId">

                            <div class="space-y-5">
                                <div>
                                    <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Waktu Mulai</label>
                                    <input type="datetime-local" name="start_time" required class="w-full rounded-xl border-gray-200 bg-gray-50 font-bold text-gray-700 focus:ring-blue-500 focus:border-blue-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Waktu Selesai</label>
                                    <input type="datetime-local" name="end_time" required class="w-full rounded-xl border-gray-200 bg-gray-50 font-bold text-gray-700 focus:ring-blue-500 focus:border-blue-500">
                                </div>
                            </div>

                            <div class="mt-8 flex gap-3">
                                <button type="submit" class="flex-1 px-6 py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl font-black uppercase text-sm transition shadow-lg shadow-blue-200">Konfirmasi</button>
                                <button type="button" @click="openModal = false" class="px-6 py-4 bg-gray-100 hover:bg-gray-200 text-gray-500 rounded-2xl font-bold uppercase text-sm transition">Batal</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div> {{-- End max-w-7xl --}}
    </div> {{-- End pt-6 (x-data) --}}

    <style>
        [x-cloak] { display: none !important; }
    </style>
</x-app-layout>
