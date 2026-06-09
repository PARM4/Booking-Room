<nav class="fixed top-0 left-0 right-0 z-40 bg-white border-b border-gray-100 px-6 py-4 flex items-center justify-between md:hidden">
    <div class="flex items-center">
        <button @click="mobileSidebarOpen = !mobileSidebarOpen" class="text-gray-500 hover:text-gray-700 focus:outline-none">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
        <span class="ml-4 font-bold text-gray-800 tracking-tight">Booking System</span>
    </div>

    <div>
        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0D8ABC&color=fff" class="h-8 w-8 rounded-full">
    </div>
</nav>