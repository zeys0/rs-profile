<header class="bg-white shadow-sm py-4 px-6 flex items-center justify-between sticky top-0 z-10">
    <div class="flex items-center">
        <button @click="isSidebarOpen = !isSidebarOpen" class="text-gray-500 focus:outline-none">
            <i class="fas fa-bars text-xl"></i>
        </button>
        <h1 class="text-xl font-semibold text-gray-800 ml-4">Dashboard Overview</h1>
    </div>

    <div class="flex items-center space-x-4">
        <div class="relative">
            <button @click="isProfileOpen = !isProfileOpen" class="flex items-center focus:outline-none">
                <img src="https://placehold.co/32x32/cc5c93/FFFFFF?text={{ substr(Auth::user()->name, 0, 1) }}" alt="User" class="w-8 h-8 rounded-full">
                <span class="ml-2 text-gray-700 hidden md:inline">{{ Auth::user()->name }}</span>
                
                <i class="fas fa-chevron-down text-xs text-gray-500 ml-2 transition-transform"
                   :class="{ 'rotate-180': isProfileOpen }"></i>
            </button>

            <div x-show="isProfileOpen" x-cloak
                 x-transition:enter="transition ease-out duration-100"
                 x-transition:enter-start="transform opacity-0 scale-95"
                 x-transition:enter-end="transform opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-75"
                 x-transition:leave-start="transform opacity-100 scale-100"
                 x-transition:leave-end="transform opacity-0 scale-95"
                 class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-20">

                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors">
                    <i class="fas fa-user-circle w-5 mr-2 text-gray-400"></i>Profile
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors">
                        <i class="fas fa-sign-out-alt w-5 mr-2 text-gray-400"></i>Log Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>