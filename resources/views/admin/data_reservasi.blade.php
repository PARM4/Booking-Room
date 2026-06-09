{{-- <x-app-layout>
    <x-slot name="header">Data Riwayat Reservasi</x-slot>

    <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl font-black text-gray-800 tracking-tight uppercase text-xs">Arsip Master Reservasi</h2>
            <p class="text-[11px] text-gray-400 font-medium mt-0.5">Pantau dan audit seluruh log data penggunaan fasilitas ruangan di dalam sistem</p>
        </div>
    </div>
    <div class="bg-white rounded-2xl border border-gray-200/60 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100">
                <thead class="bg-gray-50/70">
                    <tr>
                        <th class="px-6 py-3 text-left text-[10px] font-bold text-gray-400 uppercase tracking-wider">Pemohon</th>
                        <th class="px-6 py-3 text-left text-[10px] font-bold text-gray-400 uppercase tracking-wider">Target Ruangan</th>
                        <th class="px-6 py-3 text-left text-[10px] font-bold text-gray-400 uppercase tracking-wider">Waktu Reservasi</th>
                        <th class="px-6 py-3 text-left text-[10px] font-bold text-gray-400 uppercase tracking-wider">Tujuan Penggunaan</th>
                        <th class="px-6 py-3 text-center text-[10px] font-bold text-gray-400 uppercase tracking-wider">Status Dokumen</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-50">
                    @forelse($allBookings as $data)
                        <tr class="hover:bg-gray-50/40 transition">
                            
                            <td class="px-6 py-4 whitespace-nowrap text-xs font-bold text-gray-700">
                                <div class="flex flex-col">
                                    <span class="text-gray-800 font-black">{{ $data->user->name ?? 'N/A' }}</span>
                                    <span class="text-[10px] text-gray-400 font-medium mt-0.5">{{ $data->user->email ?? '-' }}</span>
                                </div>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-xs font-bold text-gray-700">
                                <div class="flex flex-col">
                                    <span class="text-blue-600 font-black">{{ $data->room->name ?? 'N/A' }}</span>
                                    <span class="text-[10px] text-gray-400 font-medium mt-0.5" style="text-transform: capitalize;">{{ $data->room->type ?? '-' }}</span>
                                </div>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-[11px] text-gray-600 font-bold">
                                <div class="flex items-center gap-1.5 text-gray-500 font-medium">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5 text-gray-400">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                                    </svg>
                                    <span>{{ \Carbon\Carbon::parse($data->start_time)->format('d M Y') }}</span>
                                </div>
                                <div class="text-[10px] text-gray-400 font-bold uppercase tracking-tight mt-0.5">
                                    {{ \Carbon\Carbon::parse($data->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($data->end_time)->format('H:i') }} WITA
                                </div>
                            </td>

                            <td class="px-6 py-4 text-xs font-medium text-gray-600 max-w-xs truncate">
                                {{ $data->keterangan ?? '-' }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-center text-xs font-bold">
                                @if($data->status == 'confirmed' || $data->status == 'approved')
                                    <span class="inline-flex items-center gap-1 text-[9px] font-black px-2.5 py-0.5 rounded-full bg-green-50 text-green-700 border border-green-200">
                                        <span class="w-1 h-1 rounded-full bg-green-600"></span>
                                        <span>Disetujui</span>
                                    </span>
                                @elseif($data->status == 'pending')
                                    <span class="inline-flex items-center gap-1 text-[9px] font-black px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200">
                                        <span class="w-1 h-1 rounded-full bg-amber-500"></span>
                                        <span>Pending</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 text-[9px] font-black px-2.5 py-0.5 rounded-full bg-red-50 text-red-700 border border-red-200">
                                        <span class="w-1 h-1 rounded-full bg-red-600"></span>
                                        <span>Ditolak</span>
                                    </span>
                                @endif
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="w-10 h-10 bg-gray-50 border border-gray-100 rounded-xl flex items-center justify-center mx-auto mb-3 text-gray-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.03 0 1.9.693 2.166 1.638m-7.377 0A48.536 48.536 0 0 1 12 3c1.407 0 2.788.06 4.153.179m0 0L16.5 12" />
                                    </svg>
                                </div>
                                <h4 class="text-xs font-black text-gray-700 uppercase tracking-wider">Data Tidak Ditemukan</h4>
                                <p class="text-[11px] text-gray-400 font-medium mt-0.5">Tidak ada riwayat reservasi yang cocok dengan kata kunci atau filter pencarian.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout> --}}