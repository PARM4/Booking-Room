<div id="sidebar" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="-translate-x-full"
    x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-300"
    x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full"
    :class="mobileSidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    class="fixed md:sticky top-0 left-0 z-50 flex flex-col w-64 bg-white border-r border-gray-200 h-screen shadow-sm overflow-y-auto flex-shrink-0 transform md:translate-x-0 transition-transform duration-300 ease-in-out">

    <div class="flex items-center justify-between h-20 px-8 flex-shrink-0">
        <div class="flex items-center">
            <img src="{{ asset('images/logo_unsulbar.png') }}" class="h-8 w-auto mr-3">
            <span class="text-lg font-extrabold text-gray-800 tracking-tight">Booking</span>
        </div>
        <button id="closeSidebar" @click="mobileSidebarOpen = false"
            class="md:hidden text-gray-500 hover:text-gray-700 focus:outline-none">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <a href="{{ route('profile.edit') }}"
        class="px-8 py-6 mb-2 flex flex-col items-center text-center border-b border-gray-50 hover:bg-gray-50 transition duration-200 flex-shrink-0">
        @php
            $avatarPath = Auth::user()->avatar;
            $avatarUrl =
                $avatarPath && Storage::disk('public')->exists($avatarPath)
                    ? asset('storage/' . $avatarPath)
                    : 'https://ui-avatars.com/api/?name=' .
                        urlencode(Auth::user()->name) .
                        '&background=0D8ABC&color=fff';
        @endphp

        <div class="relative">
            <img src="{{ $avatarUrl }}" alt="Profile"
                class="h-14 w-14 rounded-full object-cover border-2 border-blue-500 p-0.5 shadow-sm">
            <div class="absolute bottom-0 right-0 bg-blue-500 p-1 rounded-full border border-white">
                <svg class="w-2 h-2 text-white" fill="currentColor" viewBox="0 0 20 20">
                    <path
                        d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z">
                    </path>
                </svg>
            </div>
        </div>

        <div class="mt-3">
            <p class="text-sm font-bold text-gray-800">{{ Auth::user()->name }}</p>

            <p
                class="text-[10px] font-black uppercase tracking-widest mt-1 px-2 py-0.5 rounded-md inline-block
                @if (Auth::user()->role == 'admin') text-red-500 bg-red-50 
                @elseif(Auth::user()->role == 'staf') text-green-500 bg-green-50 
                @else text-blue-500 bg-blue-50 @endif">
                {{ Auth::user()->role ?? 'user' }}
            </p>
        </div>
    </a>

    <nav class="flex-1 px-4 py-4 space-y-6">
        <div>
            <p class="text-[10px] font-black text-gray-400 uppercase px-4 mb-2 tracking-widest">Utama</p>
            <div class="space-y-1">
                <a href="{{ route('dashboard') }}"
                    class="flex items-center px-4 py-2.5 text-sm font-semibold rounded-xl transition-all duration-200 
                   {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-600 shadow-sm' : 'text-gray-500 hover:bg-gray-50 hover:text-blue-500' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z" />
                    </svg>
                    Dashboard
                </a>
                @if (Auth::user()->role == 'staf')
                    <a href="{{ route('staf.approval') }}"
                        class="flex items-center justify-between px-4 py-2.5 text-sm font-semibold rounded-xl transition-all duration-200 {{ request()->routeIs('admin.approval') ? 'bg-blue-50 text-blue-600 shadow-sm' : 'text-gray-500 hover:bg-gray-50 hover:text-blue-500' }}">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Approval Booking
                        </div>
                        @php $pendingCount = \App\Models\Booking::where('status', 'pending')->count(); @endphp
                        @if ($pendingCount > 0)
                            <span
                                class="bg-amber-500 text-white text-[10px] font-black px-2 py-0.5 rounded-full animate-pulse">{{ $pendingCount }}</span>
                        @endif
                    </a>
                @endif

                @if (Auth::user()->role == 'user' || empty(Auth::user()->role))
                    <a href="{{ route('daftar-ruangan') }}"
                        class="flex items-center px-4 py-2.5 text-sm font-semibold rounded-xl transition-all duration-200 {{ request()->routeIs('daftar-ruangan') ? 'bg-blue-50 text-blue-600 shadow-sm' : 'text-gray-500 hover:bg-gray-50 hover:text-blue-500' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5" />
                        </svg>
                        Daftar Ruangan
                    </a>

                    <a href="{{ route('booking-saya') }}"
                        class="flex items-center px-4 py-2.5 text-sm font-semibold rounded-xl transition-all duration-200 {{ request()->routeIs('booking-room') ? 'bg-blue-50 text-blue-600 shadow-sm' : 'text-gray-500 hover:bg-gray-50 hover:text-blue-500' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        Booking Saya
                    </a>
                @endif
            </div>
        </div>

        @if (Auth::user()->role == 'admin' || Auth::user()->role == 'staf')
            <div>
                <p class="text-[10px] font-black text-gray-400 uppercase px-4 mb-2 tracking-widest">Manajemen Data</p>
                <div class="space-y-1">
                    <a href="{{ route('booking.index') }}"
                        class="flex items-center px-4 py-2.5 text-sm font-semibold rounded-xl transition-all duration-200 {{ request()->routeIs('booking.index') ? 'bg-blue-50 text-blue-600 shadow-sm' : 'text-gray-500 hover:bg-gray-50 hover:text-blue-500' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        Data Reservasi
                    </a>

                    <a href="{{ route('admin.data.ruangan') }}"
                        class="flex items-center px-4 py-2.5 text-sm font-semibold rounded-xl transition-all duration-200 {{ request()->routeIs('admin.data.ruangan') ? 'bg-blue-50 text-blue-600 shadow-sm' : 'text-gray-500 hover:bg-gray-50 hover:text-blue-500' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5" />
                        </svg>
                        Data Ruangan
                    </a>

                    @if (Auth::user()->role == 'admin')
                        <a href="{{ route('admin.management.users.index') }}"
                            class="flex items-center px-4 py-2.5 text-sm font-semibold rounded-xl transition-all duration-200 {{ request()->routeIs('admin.management.users.index') ? 'bg-blue-50 text-blue-600 shadow-sm' : 'text-gray-500 hover:bg-gray-50 hover:text-blue-500' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            Manajemen User
                        </a>
                        <a href="{{ route('activity-log.index') }}"
                            class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition">

                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>

                            <span>Log Aktivitas</span>

                        </a>
                    @elseif (Auth::user()->role == 'staf')
                        <a href="{{ route('staf.jadwal.index') }}"
                            class="flex items-center px-4 py-2.5 text-sm font-semibold rounded-xl transition-all duration-200 {{ request()->routeIs('staf.jadwal.index') ? 'bg-blue-50 text-blue-600 shadow-sm' : 'text-gray-500 hover:bg-gray-50 hover:text-blue-500' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            Jadwal
                        </a>
                        <a href="{{ route('matkul.index') }}"
                            class="flex items-center px-4 py-2.5 text-sm font-semibold rounded-xl transition-all duration-200 {{ request()->routeIs('staf.matkul.*') ? 'bg-blue-50 text-blue-600 shadow-sm' : 'text-gray-500 hover:bg-gray-50 hover:text-blue-500' }}">

                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                            </svg>

                            Mata Kuliah
                        </a>
                        {{-- <a href="{{ route('dosen.index') }}" 
                        class="flex items-center px-4 py-2.5 text-sm font-semibold rounded-xl transition-all duration-200 {{ request()->routeIs('dosen.index') ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">

                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                </path>
                            </svg>

                            Data Dosen
                        </a> --}}
                    @endif
                </div>
            </div>
        @endif
    </nav>

    <div class="p-4 border-t border-gray-100 flex-shrink-0">
        <form id="logout-form" method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="button" onclick="konfirmasiKeluar()"
                class="flex items-center w-full px-4 py-2.5 text-sm font-bold text-red-500 hover:bg-red-50 hover:text-red-700 rounded-xl transition-all duration-200">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M17 16l4-4-4-4m5 4H9m3-9H7a2 2 0 00-2 2v10a2 2 0 002 2h5" />
                </svg>
                Logout
            </button>
        </form>
    </div>

    <script>
        function konfirmasiKeluar() {
            Swal.fire({
                title: 'Konfirmasi Keluar',
                text: "Apakah Anda yakin ingin keluar dari sistem?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#2563eb', // Warna Biru Utama Dashboard Anda
                cancelButtonColor: '#d1d5db', // Warna Abu-abu border halus
                confirmButtonText: 'Ya, Keluar',
                cancelButtonText: 'Batal',
                customClass: {
                    popup: 'rounded-2xl', // Agar sudut kotak melengkung rapi serasi dengan dashboard
                    title: 'text-base font-black text-gray-800 uppercase tracking-tight',
                    htmlContainer: 'text-xs text-gray-400 font-medium'
                }
            }).then((result) => {
                // Jika user memilih tombol 'Ya, Keluar', form akan di-submit lewat JS
                if (result.isConfirmed) {
                    document.getElementById('logout-form').submit();
                }
            })
        }
    </script>
</div>
