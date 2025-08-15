<style>
/* Animasi untuk kartu saat muncul */
        .slide-item {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.5s ease-out, transform 0.5s ease-out;
        }
        .slide-item.is-active {
            opacity: 1;
            transform: translateY(0);
        }
    </style>


    <!-- Header dengan Gambar Hero -->
    <header class="w-full">
        <!-- Pastikan path asset sesuai dengan struktur proyek Laravel Anda -->
        <img src="https://placehold.co/1920x600/FCE7F3/EC4899?text=Aca+Dental+Clinic" alt="Banner Kedokteran Gigi Anak" class="w-full h-64 md:h-96 object-cover">
    </header>

    <!-- Konten Utama -->
    <main class="container mx-auto px-6 md:px-12">

        <!-- Bagian 1: Klinik Homey dan Fun -->
        <section class="py-16 md:py-24">
            <div class="flex flex-col md:flex-row items-center gap-12 md:gap-20">
                <!-- Kolom Kiri: Gambar dengan Dekorasi -->
                <div class="w-full md:w-5/12 flex justify-center">
                    <div class="relative group">
                        <div class="absolute -inset-2 bg-brand-pink-light rounded-full transform transition-transform duration-300 group-hover:scale-110 opacity-70 blur-md"></div>
                        <img src="https://placehold.co/350x350/FFFFFF/333333?text=Anak+Ceria" alt="Anak perempuan ceria di klinik gigi" class="relative rounded-full w-64 h-64 md:w-80 md:h-80 object-cover shadow-2xl border-4 border-white">
                        <span class="absolute top-10 -right-5 text-5xl transform -rotate-12 transition-transform duration-300 group-hover:rotate-0 group-hover:scale-125 text-yellow-400">✨</span>
                        <div class="absolute bottom-8 -left-8 text-pink-400 text-6xl transform rotate-12 transition-transform duration-300 group-hover:rotate-6 group-hover:scale-110">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                        </div>
                    </div>
                </div>
                <!-- Kolom Kanan: Teks Deskripsi -->
                <div class="w-full md:w-7/12 text-center md:text-left">
                    <h2 class="text-3xl md:text-4xl font-extrabold text-gray-800 mb-4 leading-tight">
                        Klinik Perawatan Gigi Anak <br class="hidden md:block"> yang <span class="text-brand-pink">Homey dan Fun</span>
                    </h2>
                    <p class="text-gray-600 leading-relaxed text-lg">
                        Membawa anak ke dokter gigi sering kali menjadi tantangan. Di Aca Dental, kami mengubahnya menjadi pengalaman positif yang ditunggu-tunggu si kecil.
                    </p>
                    <p class="text-gray-600 leading-relaxed mt-4">
                        Ruang tunggu dan perawatan kami didesain khusus agar lebih *kids-friendly*, menciptakan suasana nyaman yang mengurangi kecemasan. Orang tua tenang, anak pun senang selama proses perawatan berlangsung.
                    </p>
                </div>
            </div>
        </section>

        <!-- Bagian 2: Hasil Perawatan (Slider AlpineJS) -->
        <section class="py-16 md:py-24 -mx-6 md:-mx-12 px-6 md:px-12">
            <h2 class="text-3xl font-bold text-center text-accent mb-12">Our Treatment Result</h2>
            <div x-data="slider()" @mouseenter="stopAutoplay()" @mouseleave="startAutoplay()" class="relative w-full max-w-5xl mx-auto">
                <!-- Kontainer Slider -->
                <div x-ref="slider" class="overflow-hidden">
                    <div class="flex -ml-4" :style="`transform: translateX(-${currentIndex * (100 / slidesPerView)}%);`" style="transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);">
                        <!-- Slides -->
                        <template x-for="(slide, index) in slides" :key="index">
                            <div class="w-full md:w-1/3 flex-shrink-0 px-4 group slide-item" :class="{'is-active': isSlideVisible(index) }">
                                <img :src="`https://placehold.co/400x300/fce7f3/ca558a?text=Gigi+${index + 1}`" :alt="`Hasil perawatan gigi ${index + 1}`" class="w-full h-56 object-cover rounded-xl shadow-lg transition-transform duration-300 group-hover:scale-105">
                            </div>
                        </template>
                    </div>
                </div>
                <!-- Tombol Navigasi -->
                <button @click="prev()" class="absolute top-1/2 -translate-y-1/2 -left-4 md:-left-6 bg-white/80 backdrop-blur-sm text-brand-pink rounded-full p-2 shadow-md hover:bg-brand-pink hover:text-white transition-all duration-300 focus:outline-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                </button>
                <button @click="next()" class="absolute top-1/2 -translate-y-1/2 -right-4 md:-right-6 bg-white/80 backdrop-blur-sm text-brand-pink rounded-full p-2 shadow-md hover:bg-brand-pink hover:text-white transition-all duration-300 focus:outline-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                </button>
            </div>
        </section>

        <!-- Bagian 3: Dokter Kami (Slider AlpineJS) -->
        <section class="py-16 md:py-24">
            <h2 class="text-3xl font-bold text-center text-accent mb-12">Our Doctors</h2>
            <div x-data="slider('doctors')" @mouseenter="stopAutoplay()" @mouseleave="startAutoplay()" class="relative w-full max-w-5xl mx-auto">
                <!-- Kontainer Slider -->
                <div x-ref="slider" class="overflow-hidden">
                    <div class="flex -ml-4" :style="`transform: translateX(-${currentIndex * (100 / slidesPerView)}%);`" style="transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);">
                        <!-- Slides -->
                        <template x-for="(doctor, index) in doctors" :key="index">
                            <div class="w-full md:w-1/3 flex-shrink-0 px-4 slide-item" :class="{'is-active': isSlideVisible(index) }">
                                 <div class="bg-white rounded-xl shadow-lg overflow-hidden flex flex-col h-full group">
                                    <div class="overflow-hidden h-64"><img :src="doctor.image" :alt="`Foto ${doctor.name}`" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300"></div>
                                    <div class="p-6 text-left flex-grow flex flex-col">
                                        <h3 class="text-xl font-bold text-gray-800" x-text="doctor.name"></h3>
                                        <p class="text-gray-500 mb-4 flex-grow" x-text="doctor.specialty"></p>
                                        <a href="#" class="inline-block bg-accent text-white text-sm font-semibold px-5 py-2.5 rounded-full hover:bg-opacity-90 transition-colors mt-auto self-start group-hover:shadow-lg group-hover:-translate-y-1 transform">
                                            Lihat Profil
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
                <!-- Tombol Navigasi -->
                <button @click="prev()" class="absolute top-1/2 -translate-y-1/2 -left-4 md:-left-6 bg-white/80 backdrop-blur-sm text-brand-pink rounded-full p-2 shadow-md hover:bg-brand-pink hover:text-white transition-all duration-300 focus:outline-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                </button>
                <button @click="next()" class="absolute top-1/2 -translate-y-1/2 -right-4 md:-right-6 bg-white/80 backdrop-blur-sm text-brand-pink rounded-full p-2 shadow-md hover:bg-brand-pink hover:text-white transition-all duration-300 focus:outline-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                </button>
            </div>
        </section>

    </main>

    <script>
        // Logika Slider AlpineJS
        function slider(type = 'images') {
            return {
                currentIndex: 0,
                slidesPerView: 3,
                autoplay: null,
                autoplaySpeed: 4000,
                slides: [],
                doctors: [
                    { name: 'drg. Welly A., Sp.KGA', specialty: 'Spesialis Kedokteran Gigi Anak', image: 'https://placehold.co/400x400/F3F4F6/333333?text=Dokter+1' },
                    { name: 'drg. Charlza H., Sp.KGA', specialty: 'Spesialis Kedokteran Gigi Anak', image: 'https://placehold.co/400x400/F3F4F6/333333?text=Dokter+2' },
                    { name: 'drg. Prima A., Sp.KGA', specialty: 'Spesialis Kedokteran Gigi Anak', image: 'https://placehold.co/400x400/F3F4F6/333333?text=Dokter+3' },
                    { name: 'drg. Anisa R., Sp.KGA', specialty: 'Spesialis Kedokteran Gigi Anak', image: 'https://placehold.co/400x400/F3F4F6/333333?text=Dokter+4' },
                    { name: 'drg. Budi S., Sp.KGA', specialty: 'Spesialis Kedokteran Gigi Anak', image: 'https://placehold.co/400x400/F3F4F6/333333?text=Dokter+5' },
                ],

                get totalSlides() {
                    return this.slides.length;
                },

                init() {
                    if (type === 'doctors') {
                        this.slides = this.doctors;
                    } else {
                        // Inisialisasi slide gambar
                        this.slides = Array.from({ length: 6 });
                    }
                    
                    this.updateSlidesPerView();
                    window.addEventListener('resize', () => this.updateSlidesPerView());
                    this.startAutoplay();
                },

                updateSlidesPerView() {
                    if (window.innerWidth < 768) {
                        this.slidesPerView = 1;
                    } else {
                        this.slidesPerView = 3;
                    }
                    if (this.currentIndex > this.totalSlides - this.slidesPerView) {
                        this.currentIndex = this.totalSlides - this.slidesPerView;
                    }
                },
                
                isSlideVisible(index) {
                    return index >= this.currentIndex && index < this.currentIndex + this.slidesPerView;
                },

                next() {
                    if (this.currentIndex < this.totalSlides - this.slidesPerView) {
                        this.currentIndex++;
                    } else {
                        this.currentIndex = 0;
                    }
                    this.resetAutoplay();
                },
                
                prev() {
                    if (this.currentIndex > 0) {
                        this.currentIndex--;
                    } else {
                        this.currentIndex = this.totalSlides - this.slidesPerView;
                    }
                    this.resetAutoplay();
                },

                startAutoplay() {
                    this.autoplay = setInterval(() => {
                        this.next();
                    }, this.autoplaySpeed);
                },

                stopAutoplay() {
                    clearInterval(this.autoplay);
                },

                resetAutoplay() {
                    this.stopAutoplay();
                    this.startAutoplay();
                }
            }
        }
    </script>