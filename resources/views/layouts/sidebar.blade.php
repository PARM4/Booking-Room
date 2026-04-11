<!-- Sidebar Container -->
<div class="flex flex-col w-64 bg-white border-r border-gray-200 h-screen sticky top-0 shadow-sm">
    
    <!-- Logo -->
    <div class="flex items-center h-20 px-8">
        <img src="{{ asset('images/logoBookings.PNG') }}" class="h-8 w-auto mr-3">
        <span class="text-lg font-extrabold text-gray-800 tracking-tight">Booking Room</span>
    </div>

    <!-- User Profile Info (DIBUNGKUS LINK KE PROFILE) -->
    <a href="{{ route('profile.edit') }}" class="px-8 py-6 mb-4 flex flex-col items-center text-center border-b border-gray-50 hover:bg-gray-50 transition duration-200">
        
        @php
            // Memastikan path benar: jika di DB tersimpan 'avatars/xxx.jpg', maka Storage::url akan mengubahnya jadi /storage/avatars/xxx.jpg
            $avatarPath = Auth::user()->avatar;
            $avatarUrl = $avatarPath && Storage::disk('public')->exists($avatarPath)
                ? asset('storage/' . $avatarPath) 
                : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=0D8ABC&color=fff';
        @endphp

        <div class="relative">
            <img 
                src="{{ $avatarUrl }}" 
                alt="Profile"
                class="h-14 w-14 rounded-full object-cover border-2 border-blue-500 p-0.5 shadow-sm"
            >
            <!-- Indikator Edit (Opsional) -->
            <div class="absolute bottom-0 right-0 bg-blue-500 p-1 rounded-full border border-white">
                <svg class="w-2 h-2 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"></path></svg>
            </div>
        </div>

        <div class="mt-3">
            <p class="text-sm font-bold text-gray-800">{{ Auth::user()->name }}</p>
            <p class="text-[10px] text-blue-500 font-black uppercase tracking-widest mt-1">
                {{ Auth::user()->role ?? 'Edit Profile' }}
            </p>
        </div>
    </a>

    <!-- Navigation Menu -->
    <nav class="flex-1 px-4 space-y-1">
        
        <p class="text-[10px] font-bold text-gray-400 uppercase px-4 mb-4 tracking-widest">
            Master
        </p>

        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}" 
           class="flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 
           {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-600 shadow-sm' : 'text-gray-500 hover:bg-gray-50 hover:text-blue-500' }}">
            
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2 7-7 7 7 2 2M5 10v10h3m10-10v10h-3M9 20v-4h6v4""")/>>
            </svg>

            Dashboard
        </a>

        <!-- Data Reservasi -->
        <a href="{{ route('bookings.index') }}" 
           class="flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 
           {{ request()->routeIs('bookings.index') ? 'bg-blue-50 text-blue-600 shadow-sm' : 'text-gray-500 hover:bg-gray-50 hover:text-blue-500' }}">
            
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2""")/>>
            </svg>

            Data Reservasi
        </a>

        <!-- Logout -->
        <div class="pt-4 mt-4 border-t border-gray-100 px-4">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" 
                    class="flex items-center w-full py-2 text-sm font-semibold text-red-500 hover:text-red-700 transition-colors">
                    
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4-4-4M21 12H7""")/>>
                    </svg>

                    Logout
                </button>
            </form>
        </div>

    </nav>
</div>
