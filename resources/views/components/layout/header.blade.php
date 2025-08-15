<style>
    [x-cloak] {
        display: none !important;
    }
</style>

<div x-data="headerState" @scroll.window="handleScroll">

    <!-- Top Bar - Fixed at top, slides up on scroll -->
    <div id="top-bar" x-ref="topBar"
        class="bg-[#ca558a] fixed top-0 left-0 right-0 z-50 transition-transform duration-500 ease-in-out"
        :class="{ '-translate-y-full': !topBarVisible }">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-2 text-xs text-white">
                <div class="flex items-center space-x-4">
                    <a href="tel:02150829292" class="hover:opacity-80"><span><i class="fas fa-phone-alt mr-1"></i> (021)
                            50829292</span></a>
                    <a href="https://wa.me/622150829282" class="hidden sm:inline-flex hover:opacity-80"><span><i
                                class="fab fa-whatsapp mr-1"></i> (021) 50829282</span></a>
                </div>
                <div class="flex items-center space-x-6 font-medium">
                    <a href="#" class="hidden sm:flex items-center space-x-2 transition-opacity hover:opacity-80"><i
                            class="fas fa-map-marker-alt"></i><span>Lokasi RS</span></a>
                    <div class="flex items-center space-x-5">
                        <a href="{{ route('login')}}" class="relative group"><span>Masuk / Daftar</span><span
                                class="absolute -bottom-0.5 left-0 w-full h-px bg-white scale-x-0 group-hover:scale-x-100"></span></a>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Navigation - Fixed below top bar -->
    <header class="bg-white fixed left-0 right-0 z-40 shadow-md transition-all duration-500 ease-in-out"
        :style="`top: ${topBarVisible ? topBarHeight : 0}px`">
        <nav @mouseleave="desktopDropdownOpen = null" class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <a href="{{route('home')}}"><img src="{{ asset('assets-logo/logo-rsigm.png') }}" alt="Logo RSIGM"
                        class="h-10 sm:h-12"></a>
                <div class="hidden lg:flex items-center space-x-8 text-sm font-medium text-gray-700">
                    <a href="{{route('about')}}" class="group" @mouseenter="desktopDropdownOpen = null"><span>TENTANG
                            KAMI</span><span
                            class="block h-0.5 max-w-0 bg-[#ca558a] transition-all group-hover:max-w-full"></span></a>
                    <div @mouseenter="desktopDropdownOpen = 'layanan'" class="relative"><a href="#"
                            class="cursor-pointer"><span class="flex items-center">LAYANAN <i
                                    class="fas fa-chevron-down text-xs ml-2"
                                    :class="{ 'rotate-180': desktopDropdownOpen === 'layanan' }"></i></span><span
                                class="block h-0.5 max-w-0 bg-[#ca558a] transition-all"
                                :class="{ 'max-w-full': desktopDropdownOpen === 'layanan' }"></span></a>
                        <div x-show="desktopDropdownOpen === 'layanan'" x-transition x-cloak
                            class="absolute left-0 mt-2 w-48 bg-white rounded-md z-20 border shadow-lg">
                            <a href="#"
                                class="block px-4 py-2 text-sm hover:bg-[#ca558a] hover:text-white hover:opacity-50">Behel
                                Gigi</a>
                            <a href="#"
                                class="block px-4 py-2 text-sm hover:bg-[#ca558a] hover:text-white hover:opacity-50">Bleaching
                                Gigi</a>
                            <a href="#"
                                class="block px-4 py-2 text-sm hover:bg-[#ca558a] hover:text-white hover:opacity-50">Gigi
                                Tiruan</a>
                            <a href="#"
                                class="block px-4 py-2 text-sm hover:bg-[#ca558a] hover:text-white hover:opacity-50">Pencabutan
                                Gigi</a>
                            <a href="#"
                                class="block px-4 py-2 text-sm hover:bg-[#ca558a] hover:text-white hover:opacity-50">Implan
                                Gigi</a>
                        </div>

                    </div>
                    <div @mouseenter="desktopDropdownOpen = 'pasien'" class="relative"><a href="#"
                            class="cursor-pointer"><span class="flex items-center">PASIEN <i
                                    class="fas fa-chevron-down text-xs ml-2"
                                    :class="{ 'rotate-180': desktopDropdownOpen === 'pasien' }"></i></span><span
                                class="block h-0.5 max-w-0 bg-[#ca558a] transition-all"
                                :class="{ 'max-w-full': desktopDropdownOpen === 'pasien' }"></span></a>
                        <div x-show="desktopDropdownOpen === 'pasien'" x-transition x-cloak
                            class="absolute left-0 mt-2 w-48 bg-white rounded-md z-20 border shadow-lg"><a
                                href="/cari-dokter"
                                class="block px-4 py-2 text-sm hover:bg-[#ca558a] hover:opacity-50 hover:text-white">Jadwal
                                Dokter</a><a href="#"
                                class="block px-4 py-2 text-sm hover:bg-[#ca558a] hover:opacity-50 hover:text-white">Rawat
                                Inap</a></div>
                    </div>
                    <a href="/not" class="group" @mouseenter="desktopDropdownOpen = null"><span>RESERVASI
                            ONLINE</span><span
                            class="block h-0.5 max-w-0 bg-[#ca558a] transition-all group-hover:max-w-full"></span></a>
                    <a href="{{route('news.blog')}}" class="group" @mouseenter="desktopDropdownOpen = null"><span>BERITA &
                            ARTIKEL KESEHATAN</span><span
                            class="block h-0.5 max-w-0 bg-[#ca558a] transition-all group-hover:max-w-full"></span></a>

                </div>
                <div class="lg:hidden">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" aria-label="Buka Menu"
                        class="w-10 h-10 flex items-center justify-center rounded-md hover:bg-gray-100">
                        <div class="space-y-1.5"><span
                                class="block w-6 h-0.5 bg-gray-700 rounded-full transition-transform duration-300"
                                :class="{ 'rotate-45 translate-y-2': mobileMenuOpen }"></span><span
                                class="block w-6 h-0.5 bg-gray-700 rounded-full transition-opacity duration-300"
                                :class="{ 'opacity-0': mobileMenuOpen }"></span><span
                                class="block w-6 h-0.5 bg-gray-700 rounded-full transition-transform duration-300"
                                :class="{ '-rotate-45 -translate-y-2': mobileMenuOpen }"></span></div>
                    </button>
                </div>
            </div>
        </nav>
    </header>

    <!-- Spacer to prevent content from being hidden behind fixed header -->
    <div :style="`height: ${topBarHeight + navBarHeight}px`"></div>

    <div x-show="mobileMenuOpen" @keydown.escape.window="mobileMenuOpen = false" x-cloak
        class="lg:hidden fixed inset-0 z-[100] flex items-start justify-center pt-16 sm:pt-24 bg-black/70"
        aria-modal="true" role="dialog">

        <div @click.away="mobileMenuOpen = false" x-cloak
            class="bg-white w-full max-w-md rounded-lg p-6 relative mx-4 shadow-xl">

            <button @click="mobileMenuOpen = false" aria-label="Tutup Menu"
                class="absolute top-4 right-4 text-gray-500 hover:text-gray-800">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
            <div class="space-y-4 mt-4">
                <a href="{{route('about')}}"
                    class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-100">TENTANG
                    KAMI</a>
                <div><button @click="toggleMobileDropdown('layanan')"
                        class="w-full flex justify-between items-center px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-100"><span>LAYANAN</span><i
                            class="fas fa-chevron-down text-xs transition-transform"
                            :class="{ 'rotate-180': mobileDropdownOpen === 'layanan' }"></i></button>
                    <div x-show="mobileDropdownOpen === 'layanan'" x-collapse x-cloak
                        class="mt-1 pl-4 bg-gray-50 rounded-md"><a href="#"
                            class="block px-3 py-2 rounded-md text-sm hover:bg-gray-200">Behel Gigi</a><a href="#"
                            class="block px-3 py-2 rounded-md text-sm hover:bg-gray-200">Bleaching
                            Gigi</a></div>
                </div>
                <div><button @click="toggleMobileDropdown('pasien')"
                        class="w-full flex justify-between items-center px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-100"><span>PASIEN</span><i
                            class="fas fa-chevron-down text-xs transition-transform"
                            :class="{ 'rotate-180': mobileDropdownOpen === 'pasien' }"></i></button>
                    <div x-show="mobileDropdownOpen === 'pasien'" x-collapse x-cloak
                        class="mt-1 pl-4 bg-gray-50 rounded-md"><a href="/cari-dokter"
                            class="block px-3 py-2 rounded-md text-sm hover:bg-gray-200">Cari Dokter</a><a href="#"
                            class="block px-3 py-2 rounded-md text-sm hover:bg-gray-200">Daftar
                            Online</a></div>
                </div>
                <a href="/BLANK"
                    class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-100">RESERVASI
                    ONLINE</a>
                <a href="{{route('news.blog')}}"
                    class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-100">BERITA &
                    ARTIKEL KESEHATAN</a>

            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('headerState', () => ({
            mobileMenuOpen: false,
            desktopDropdownOpen: null,
            mobileDropdownOpen: null,
            topBarVisible: true,
            lastScrollY: window.scrollY,
            topBarHeight: 0,
            navBarHeight: 0,
            scrollThrottle: null,

            init() {
                this.$nextTick(() => {
                    // Calculate heights
                    const topBar = this.$refs.topBar;
                    if (topBar) {
                        this.topBarHeight = topBar.offsetHeight;
                    }

                    // Estimate navbar height (py-4 = 1rem top + 1rem bottom = 32px, plus logo height ~48px)
                    this.navBarHeight = 80;
                });

                this.$watch('mobileMenuOpen', (value) => {
                    document.body.style.overflow = value ? 'hidden' : '';
                });
            },

            handleScroll() {
                const currentScrollY = window.scrollY;

                // Show top bar when at the very top
                if (currentScrollY <= 10) {
                    this.topBarVisible = true;
                }
                // Hide when scrolling down past 100px
                else if (currentScrollY > 100 && currentScrollY > this.lastScrollY) {
                    this.topBarVisible = false;
                }
                // Show when scrolling up and past 50px
                else if (currentScrollY < this.lastScrollY && currentScrollY > 50) {
                    this.topBarVisible = true;
                }

                this.lastScrollY = currentScrollY;
            },

            toggleMobileDropdown(menu) {
                this.mobileDropdownOpen = this.mobileDropdownOpen === menu ? null : menu;
            }
        }));
    });
</script>