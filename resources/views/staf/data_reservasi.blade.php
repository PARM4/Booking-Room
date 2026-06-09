<x-app-layout>
    <div class="flex-1 min-h-screen bg-gray-50/50">
        <div class="px-8 py-6 bg-white border-b border-gray-100 flex justify-between items-center">
            <div>
                <h1 class="text-xl font-bold text-gray-800 tracking-tight">LOG RIWAYAT TRANSAKSI RESERVASI</h1>
                <p class="text-xs text-gray-400 mt-1">Mode Operator: Menampilkan semua data peminjaman ruangan yang telah selesai diproses.</p>
            </div>
            
            {{-- <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl text-xs font-semibold shadow-sm transition-all flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Cetak Laporan
            </button> --}}
        </div>

        <div class="p-8">
            <div class="w-full bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/70 text-gray-500 text-xs font-bold uppercase tracking-wider border-b border-gray-100">
                                <th class="px-8 py-4">Nama Peminjam</th>
                                <th class="px-8 py-4">Nama Ruangan</th>
                                <th class="px-8 py-4">Tanggal & Sesi Waktu</th>
                                <th class="px-8 py-4">Mata Kuliah / Keperluan</th>
                                <th class="px-8 py-4">Dosen Pengampu</th>
                                <th class="px-8 py-4 text-center">Status Akhir</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm text-gray-600">
                            @forelse($allBookings as $booking)
                                <tr class="hover:bg-gray-50/40 transition-colors">
                                    
                                    <td class="px-8 py-4">
                                        <div class="font-semibold text-gray-800">{{ $booking->user->name ?? 'User' }}</div>
                                        <div class="text-xs text-gray-400 mt-0.5">{{ $booking->user->email ?? '-' }}</div>
                                    </td>

                                    <td class="px-8 py-4">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-blue-50 text-blue-600 tracking-wide uppercase">
                                            {{ $booking->name_room }}
                                        </span>
                                    </td>

                                    <td class="px-8 py-4">
                                        <div class="font-medium text-gray-800">
                                            {{ \Carbon\Carbon::parse($booking->date)->translatedFormat('d F Y') }}
                                        </div>
                                        <div class="text-xs text-gray-400 mt-0.5">
                                            {{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }} WITA
                                        </div>
                                    </td>

                                    <td class="px-8 py-4">
                                        <div class="font-semibold text-gray-700 tracking-wide">{{ $booking->kode_matkul }}</div>
                                        <div class="text-xs text-gray-400 max-w-xs truncate mt-0.5">
                                            {{ $booking->matakuliah->nama_matkul ?? 'Kuliah Insidental' }}
                                        </div>
                                    </td>

                                    <td class="px-8 py-4 text-gray-500 font-medium">
                                        {{ $booking->dosen->nama_dosen ?? '--'}}
                                    </td>

                                    <td class="px-8 py-4 text-center">
                                        @if($booking->status == 'selesai')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-green-50 text-green-600 border border-green-100">
                                                <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                                DISETUJUI
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-red-50 text-red-600 border border-red-100">
                                                <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                                DITOLAK
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-8 py-16 text-center text-gray-400">
                                        <div class="flex flex-col items-center justify-center space-y-3">
                                            <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0a2 2 0 01-2 2H6a2 2 0 01-2-2m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-4m-8 0H4m4 0a2 2 0 012-2h4a2 2 0 012 2" />
                                            </svg>
                                            <div class="text-sm font-semibold text-gray-400">Belum Ada Log Transaksi Masuk</div>
                                            <div class="text-xs text-gray-300">Semua riwayat reservasi yang disetujui atau ditolak akan muncul di sini.</div>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($allBookings->hasPages())
                    <div class="px-8 py-4 bg-gray-50/50 border-t border-gray-100">
                        {{ $allBookings->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>