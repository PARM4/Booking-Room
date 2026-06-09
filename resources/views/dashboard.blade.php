<x-app-layout>
    {{-- Mematikan header bawaan agar layout menyatu dengan top nav responsif --}}
    {{-- <x-slot name="header">Dashboard</x-slot> --}}
    <div x-data="{ openModal: {{ session('conflict_error') ? 'true' : 'false' }}, defaultRoomId: '{{ old('room_id', '') }}' }">
        @if (Auth::user()->role == 'admin' || Auth::user()->role == 'staf')
            <div
                class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-{{ auth()->user()->role == 'staf' ? '4' : '3' }} gap-5 mb-6">
                <di
                    class="bg-white p-5 rounded-2xl border border-gray-200/60 shadow-xs flex items-center justify-between">
                    <div>
                        <span class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider">Total
                            Pengguna</span>
                        <span class="block text-2xl font-black text-gray-800 mt-1">{{ $totalPengguna }}</span>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-2.533-3.076l-1.408-.569a1.01 1.01 0 0 0-1.22.428l-.758 1.137a12.054 12.054 0 0 1-5.204-5.204l1.137-.758a1.01 1.01 0 0 0 .428-1.22l-.569-1.408a4.125 4.125 0 0 0-3.076-2.533A9.307 9.307 0 0 0 3 4.472a9.345 9.345 0 0 0 .372 2.624M15 19.128v-3.136a1.205 1.205 0 0 0-.752-1.098l-1.14-.455a4.73 4.73 0 0 0-3.136 0l-1.14.455a1.205 1.205 0 0 0-.752 1.098v3.136m11.332-1.314a9.38a9.38 0 0 0-3.834-3.834m0 0a1.5 1.5 0 1 0-2.122-2.122m0 0a9.38a9.38 0 0 0-3.834 3.834m3.834-3.834V4.5" />
                        </svg>
                    </div>
                </di>
                <div
                    class="bg-white p-5 rounded-2xl border border-gray-200/60 shadow-xs flex items-center justify-between">
                    <div>
                        <span class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider">Total
                            Ruangan</span>
                        <span class="block text-2xl font-black text-gray-800 mt-1">{{ $totalRuangan }}</span>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 16.5h1.5m3 0H15M6 21v-3a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v3" />
                        </svg>
                    </div>
                </div>

                <div
                    class="bg-white p-5 rounded-2xl border border-gray-200/60 shadow-xs flex items-center justify-between">
                    <div>
                        <span class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider">Reservasi Hari
                            Ini</span>
                        <span class="block text-2xl font-black text-gray-800 mt-1">{{ $reservasiHariIni }}</span>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                        </svg>
                    </div>
                </div>

                @if (auth()->user()->role == 'staf')
                    <div
                        class="bg-white p-5 rounded-2xl border border-gray-200/60 shadow-xs flex items-center justify-between">
                        <div>
                            <span class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider">Butuh
                                Approval</span>
                            <span class="block text-2xl font-black text-amber-500 mt-1">{{ $butuhApproval }}</span>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/xl" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </div>
                    </div>
                @endif

            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-6">

                <div
                    class="bg-white rounded-2xl p-5 border border-gray-200/60 shadow-sm lg:col-span-2 flex flex-col justify-between">
                    <div class="mb-2">
                        <h3 class="text-xs font-black text-gray-700 uppercase tracking-wider">Grafik Tren Penggunaan
                            Ruang
                        </h3>
                        <p class="text-[11px] text-gray-400 font-medium">Data intensitas peminjaman berdasarkan tanggal
                            aktivitas</p>
                    </div>
                    <div class="relative w-full h-44">
                        <canvas id="lineChartBooking"></canvas>
                    </div>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-gray-200/60 shadow-sm flex flex-col justify-between">

                    <div class="p-6 bg-white rounded-2xl border border-gray-100 space-y-5">
                        <div>
                            <h3 class="text-xs font-black text-gray-400 uppercase tracking-wider">Kategori Ruangan</h3>
                            <p class="text-[11px] text-gray-400 mt-0.5">Total inventaris ruangan terdaftar</p>
                        </div>

                        <div class="space-y-3">
                            <div
                                class="flex justify-between items-center p-3 bg-gray-50/75 rounded-xl border border-gray-100">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-2 h-2 bg-indigo-600 rounded-full"></span>
                                    <span class="text-xs font-bold text-gray-600">Ruang Kelas</span>
                                </div>
                                <span
                                    class="text-xs font-black text-gray-700 bg-white px-2.5 py-1 rounded-md border shadow-2xs">{{ $totalTeori }}
                                    Ruangan</span>
                            </div>

                            <div
                                class="flex justify-between items-center p-3 bg-gray-50/75 rounded-xl border border-gray-100">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-2 h-2 bg-indigo-400 rounded-full"></span>
                                    <span class="text-xs font-bold text-gray-600">Laboratorium</span>
                                </div>
                                <span
                                    class="text-xs font-black text-gray-700 bg-white px-2.5 py-1 rounded-md border shadow-2xs">{{ $totalLab }}
                                    Ruangan</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-200/60 shadow-sm overflow-hidden">
                <div class="p-5 border-b border-gray-100 flex justify-between items-center bg-white">
                    <h3 class="text-xs font-black text-gray-700 uppercase tracking-wider">Log Riwayat Transaksi
                        Reservasi
                    </h3>
                    <div class="flex items-center gap-2">
                        <input type="text" placeholder="Cari..."
                            class="text-[11px] px-3 py-1 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:border-blue-500 font-medium">
                        <button
                            class="p-1 bg-gray-50 border border-gray-200 rounded-lg text-gray-400 hover:bg-gray-100">🔍</button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-gray-50/70">
                            <tr>
                                <th
                                    class="px-6 py-3 text-left text-[10px] font-bold text-gray-400 uppercase tracking-wider">
                                    Ruangan</th>
                                <th
                                    class="px-6 py-3 text-left text-[10px] font-bold text-gray-400 uppercase tracking-wider">
                                    Waktu Mulai</th>
                                <th
                                    class="px-6 py-3 text-center text-[10px] font-bold text-gray-400 uppercase tracking-wider">
                                    Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-50">
                            @forelse($logBookings as $item)
                                <tr class="hover:bg-gray-50/40 transition">
                                    <td class="px-6 py-4 whitespace-nowrap text-xs font-bold text-gray-700">
                                        {{ $item->getRawOriginal('name_room') ?? ($item->name_room ?? 'N/A') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-[11px] text-gray-500 font-medium">
                                        {{ \Carbon\Carbon::parse($item->start_time)->format('d M Y, H:i') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        @if ($item->status == 'selesai')
                                            <span
                                                class="text-[9px] font-black px-2 py-0.5 rounded-full bg-green-50 text-green-700 border border-green-200">Disetujui</span>
                                        @elseif($item->status == 'menunggu')
                                            <span
                                                class="text-[9px] font-black px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200 animate-pulse">Pending</span>
                                        @else
                                            <span
                                                class="text-[9px] font-black px-2 py-0.5 rounded-full bg-red-50 text-red-700 border border-red-200">Ditolak</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4"
                                        class="px-6 py-8 text-center text-xs font-bold text-gray-400 uppercase tracking-widest bg-gray-50/20">
                                        Belum ada log transaksi masuk
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            {{-- user --}}
            <div x-data="{ openModal: false, defaultRoomId: '' }">

                <div
                    class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-3xl p-6 sm:p-8 text-white shadow-md relative overflow-hidden mb-6">
                    <div class="relative z-10 max-w-xl">
                        <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight">Selamat Datang,
                            {{ Auth::user()->name }}!</h2>
                        <p class="mt-2 text-sm text-blue-100 font-medium leading-relaxed">
                            Sistem Informasi Booking Room Universitas Sulawesi Barat. Silakan cari ruangan kelas atau
                            laboratorium yang kosong dan lakukan pengajuan peminjaman jadwal di menu navigasi.
                        </p>
                    </div>
                    <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-white opacity-10 rounded-full blur-xl">
                    </div>
                </div>

                <div class="mb-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-xs font-black text-gray-700 uppercase tracking-wider">Ruangan Kosong &
                                Tersedia
                            </h3>
                            <p class="text-[11px] text-gray-400 font-medium">Daftar ruangan yang siap digunakan untuk
                                menunjang kegiatan perkuliahan</p>
                        </div>
                    </div>

                    @php
                        $availableRooms = \App\Models\Room::take(4)->get();
                    @endphp

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                        @forelse($availableRooms as $room)
                            <div
                                class="bg-white border border-gray-200/60 rounded-2xl p-4 shadow-sm flex flex-col justify-between hover:border-blue-400 transition duration-200">
                                <div>
                                    <div class="flex justify-between items-center mb-3">
                                        <span
                                            class="text-[9px] font-black px-2 py-0.5 rounded-full bg-blue-50 text-blue-600 uppercase">
                                            {{ $room->type ?? 'Kelas' }}
                                        </span>
                                        <span class="text-[10px] font-bold text-green-500 flex items-center gap-1.5">
                                            <span
                                                class="w-1.5 h-1.5 rounded-full bg-green-500 inline-block animate-pulse"></span>
                                            <span>Kosong</span>
                                        </span>
                                    </div>

                                    <h4 class="text-sm font-bold text-gray-800 line-clamp-1">{{ $room->name_room }}
                                    </h4>
                                    <p class="text-[11px] text-gray-400 font-medium mt-0.5">
                                        {{ $room->location ?? 'Gedung Kuliah' }}</p>
                                    <div class="mt-2 text-[10px] bg-slate-50 text-slate-500 font-semibold px-2 py-1 rounded-md inline-flex items-center gap-1.5 border border-slate-100">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5 text-slate-400">
        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
    </svg>
    <span>Kapasitas: <span class="text-slate-700 font-black">{{ $room->kapasitas ?? '-' }} Kursi</span></span>
</div>
                                </div>

                                <div class="mt-4 pt-3 border-t border-gray-50">
                                    <a href="{{ route('booking.ruangan', $room->name_room) }}"
                                        class="block w-full bg-blue-600 hover:bg-blue-700 text-white text-center font-semibold py-2 px-4 rounded-lg transition shadow-sm text-sm">
                                        BOOKING RUANGAN
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div
                                class="col-span-full bg-white border border-gray-200/60 rounded-2xl p-8 text-center text-xs font-bold text-gray-400 uppercase tracking-widest">
                                Maaf, saat ini seluruh ruangan sedang penuh digunakan.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-200/60 shadow-sm overflow-hidden">
                <div class="p-5 border-b border-gray-100 flex justify-between items-center bg-white">
                    <h3 class="text-xs font-black text-gray-700 uppercase tracking-wider">Status Riwayat Booking Saya
                    </h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-gray-50/70">
                            <tr>
                                <th
                                    class="px-6 py-3 text-left text-[10px] font-bold text-gray-400 uppercase tracking-wider">
                                    Ruangan</th>
                                <th
                                    class="px-6 py-3 text-left text-[10px] font-bold text-gray-400 uppercase tracking-wider">
                                    Waktu Peminjaman</th>
                                <th
                                    class="px-6 py-3 text-center text-[10px] font-bold text-gray-400 uppercase tracking-wider">
                                    Status Peminjaman</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-50">
                            @php
                                $myBookings = \App\Models\Booking::with(['room'])
                                    ->where('user_id', Auth::user()->id)
                                    ->latest()
                                    ->take(5)
                                    ->get();
                            @endphp
                            @forelse($bookings as $item)
                                <tr class="hover:bg-gray-50/40 transition">
                                    <td class="px-6 py-4 whitespace-nowrap text-xs font-bold text-blue-600">
                                        {{ $item->name_room ?? '--' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-[11px] text-gray-500 font-medium">
                                        {{ \Carbon\Carbon::parse($item->start_time)->format('d M Y, H:i') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        @if ($item->status == 'selesai')
                                            <span
                                                class="text-[9px] font-black px-2 py-0.5 rounded-full bg-green-50 text-green-700 border border-green-200">Disetujui</span>
                                        @elseif($item->status == 'menunggu')
                                            <span
                                                class="text-[9px] font-black px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200">Menunggu</span>
                                        @else
                                            <span
                                                class="text-[9px] font-black px-2 py-0.5 rounded-full bg-red-50 text-red-700 border border-red-200">Ditolak</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3"
                                        class="px-6 py-8 text-center text-xs font-bold text-gray-400 uppercase tracking-widest bg-gray-50/20">
                                        Belum pernah melakukan transaksi booking ruangan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
        {{-- end user --}}

    </div>
    {{-- diagram --}}
    @if (Auth::user()->role == 'admin' || Auth::user()->role == 'staf')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const ctx = document.getElementById('lineChartBooking').getContext('2d');

                new Chart(ctx, {
                    type: 'line',
                    data: {
                        // Mengambil data labels hari secara dinamis dari database
                        labels: @json($days),
                        datasets: [{
                            label: 'Jumlah Booking',
                            // Mengambil data total jumlah booking secara dinamis
                            data: @json($bookingCounts),
                            borderColor: '#2563eb',
                            backgroundColor: 'rgba(37, 99, 235, 0.05)',
                            borderWidth: 3,
                            tension: 0.4,
                            fill: true,
                            pointBackgroundColor: '#2563eb',
                            pointHoverRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                // Memastikan baris Y menggunakan angka bulat (integer) karena ini jumlah data
                                ticks: {
                                    stepSize: 1,
                                    font: {
                                        size: 10,
                                        weight: 'bold'
                                    },
                                    color: '#9ca3af'
                                },
                                grid: {
                                    color: 'rgba(243, 244, 246, 0.8)'
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    font: {
                                        size: 10,
                                        weight: 'bold'
                                    },
                                    color: '#9ca3af'
                                }
                            }
                        }
                    }
                });
            });
        </script>
    @endif
    {{-- end diagram --}}
    @if (session('error'))
        <div x-data="{ openErrorModal: true }" x-show="openErrorModal"
            class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto" aria-labelledby="modal-title"
            role="dialog" aria-modal="true">

            <div x-show="openErrorModal" x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-500/75 transition-opacity"
                @click="openErrorModal = false"></div>

            <div x-show="openErrorModal" x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                class="relative transform overflow-hidden rounded-3xl bg-white p-6 text-center shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-md mx-4">

                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-red-50 mb-4">
                    <span class="text-2xl text-red-600">🛑</span>
                </div>

                <div class="mt-3 text-center sm:mt-5">
                    <h3 class="text-sm font-black uppercase tracking-wider text-red-700 mb-2" id="modal-title">
                        Permintaan Ditolak
                    </h3>
                    <div class="mt-2">
                        <p class="text-xs font-semibold leading-relaxed text-gray-500 px-2">
                            {{ session('error') }}
                        </p>
                    </div>
                </div>

                <div class="mt-6">
                    <button type="button" @click="openErrorModal = false"
                        class="inline-flex w-full justify-center rounded-xl bg-red-600 px-4 py-2.5 text-xs font-bold text-white shadow-xs hover:bg-red-500 focus:outline-none transition-all">
                        Saya Mengerti
                    </button>
                </div>
            </div>
        </div>
    @endif
</x-app-layout>
