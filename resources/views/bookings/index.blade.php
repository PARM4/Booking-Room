<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-xl text-gray-800 uppercase tracking-tight">
            {{ __('Daftar Riwayat Reservasi') }}
        </h2>
    </x-slot>

    <div class="py-6">
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-xl border border-green-200">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow-sm border border-gray-100 rounded-2xl overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50/50 text-[11px] font-black text-gray-400 uppercase tracking-widest border-b border-gray-100">
                    <tr>
                        <th class="px-8 py-5">Tanggal & Waktu</th>
                        <th class="px-6 py-5">Ruangan</th>
                        <th class="px-6 py-5">Status</th>
                        <th class="px-6 py-5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($bookings as $booking)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-8 py-6">
                                <p class="font-bold text-gray-700">{{ \Carbon\Carbon::parse($booking->start_time)->format('d M Y') }}</p>
                                <p class="text-[10px] text-gray-400 mt-0.5">{{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }} WIB</p>
                            </td>
                            <td class="px-6 py-6 font-medium text-gray-600 italic">"{{ $booking->room->name }}"</td>
                            <td class="px-6 py-6">
                                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-tighter
                                    {{ $booking->status == 'approved' ? 'bg-green-100 text-green-600' : 
                                       ($booking->status == 'rejected' ? 'bg-red-100 text-red-600' : 'bg-yellow-100 text-yellow-600') }}">
                                    {{ $booking->status }}
                                </span>
                            </td>
                            <td class="px-6 py-6 text-center">
                                <div class="flex justify-center space-x-2">
                                <!-- TOMBOL APPROVE (Tambahkan Ini) -->
                                @if($booking->status !== 'approved')
                                    <form action="{{ route('bookings.approve', $booking->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                            <button type="submit" class="p-2 text-green-500 hover:bg-green-50 rounded-lg transition-colors border border-green-100" title="Setujui">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                            </button>
                                    </form>
                                @endif
                                    <!-- TOMBOL EDIT -->
                                    <a href="{{ route('bookings.edit', $booking->id) }}" class="p-2 text-blue-500 hover:bg-blue-50 rounded-lg transition-colors border border-blue-100">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    </a>

                                    <!-- TOMBOL HAPUS -->
                                    <form action="{{ route('bookings.destroy', $booking->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus reservasi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors border border-red-100">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center text-gray-400 font-medium italic">Belum ada data reservasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
