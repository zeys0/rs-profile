<aside class="bg-white shadow-lg fixed h-full transition-all duration-300 z-20"
    :class="isSidebarOpen ? 'w-64' : 'w-20'">
    <div class="flex items-center justify-center py-6 px-4 border-b border-gray-200">
        <div class="flex items-center">
            <img src="{{ asset('assets-logo/logo-rsigm.png') }}" alt="Logo" class="h-10 w-auto">
        </div>
    </div>

    <nav class="mt-4">
        <a href="{{ route('dashboard') }}"
            class="flex items-center py-3 px-6 text-gray-600 hover:text-accent hover:bg-accent/10"
            :class="isSidebarOpen ? '' : 'justify-center'">
            <i class="fas fa-home"></i>
            <span x-show="isSidebarOpen" class="ml-3 transition-all whitespace-nowrap overflow-hidden">Dashboard</span>
        </a>

        <div>
            <button @click="isMasterMenuOpen = !isMasterMenuOpen"
                class="w-full flex items-center justify-between py-3 px-6 text-gray-600 hover:text-accent hover:bg-accent/10"
                :class="isSidebarOpen ? '' : 'justify-center'">
                <div class="flex items-center">
                    <i class="fas fa-database"></i>
                    <span x-show="isSidebarOpen" class="ml-3 transition-all whitespace-nowrap overflow-hidden">Master
                        Data</span>
                </div>
                <i x-show="isSidebarOpen" class="fas fa-chevron-down text-xs transition-transform"
                    :class="{ 'rotate-180': isMasterMenuOpen }"></i>
            </button>
            <div x-show="isMasterMenuOpen && isSidebarOpen" x-transition class="bg-gray-50">
                <a href="{{ route('dashboard.doctors.index') }}"
                    class="flex items-center py-3 pl-12 pr-6 text-gray-600 hover:text-accent text-sm">
                    <i class="fas fa-user-md w-5"></i>
                    <span class="ml-3">Data Dokter</span>
                </a>
                <a href="{{ route('dashboard.specialties.index') }}"
                    class="flex items-center py-3 pl-12 pr-6 text-gray-600 hover:text-accent text-sm">
                    <i class="fas fa-tags w-5"></i>
                    <span class="ml-3">Spesialisasi</span>
                </a>
            </div>
        </div>

        <div>
            <button @click="isContentMenuOpen = !isContentMenuOpen"
                class="w-full flex items-center justify-between py-3 px-6 text-gray-600 hover:text-accent hover:bg-accent/10"
                :class="isSidebarOpen ? '' : 'justify-center'">
                <div class="flex items-center">
                    <i class="fas fa-desktop"></i>
                    <span x-show="isSidebarOpen" class="ml-3 transition-all whitespace-nowrap overflow-hidden">Konten
                        Website</span>
                </div>
                <i x-show="isSidebarOpen" class="fas fa-chevron-down text-xs transition-transform"
                    :class="{ 'rotate-180': isContentMenuOpen }"></i>
            </button>
            <div x-show="isContentMenuOpen && isSidebarOpen" x-transition class="bg-gray-50">
                <a href="{{ route('admin.hero-uploads') }}"
                    class="flex items-center py-3 pl-12 pr-6 text-gray-600 hover:text-accent text-sm">
                    <i class="fas fa-images w-5"></i>
                    <span class="ml-3">Kelola Slide Banner</span>
                </a>
                <a href="{{ route('admin.blog-posts.index') }}"
                    class="flex items-center py-3 pl-12 pr-6 text-gray-600 hover:text-accent text-sm">
                    <i class="fas fa-newspaper w-5"></i>
                    <span class="ml-3">Kelola Berita</span>
                </a>
                <a href="#" class="flex items-center py-3 pl-12 pr-6 text-gray-600 hover:text-accent text-sm">
                    <i class="fas fa-handshake w-5"></i>
                    <span class="ml-3">Kelola Partner</span>
                </a>
                <a href="{{ route('admin.videos.index') }}"
                    class="flex items-center py-3 pl-12 pr-6 text-gray-600 hover:text-accent text-sm">
                    <i class="fab fa-youtube w-5"></i>
                    <span class="ml-3">Kelola Video</span>
                </a>
            </div>
        </div>

    </nav>
</aside>