<!-- Bekerja Sama Dengan Section -->
<section x-data="partnersCarousel" class="py-16 lg:py-24 bg-gray-50">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto">
            <h2 class="text-3xl font-bold uppercase text-gray-800">Bekerja Sama Dengan</h2>
            <div class="w-20 h-1 bg-[#ca558a] mx-auto mt-4 mb-12"></div>
        </div>

        <!-- Alpine.js Partners Carousel -->
        <div class="relative overflow-hidden">
            <div class="flex transition-transform duration-500 ease-in-out"
                :style="`transform: translateX(-${currentSlide * (100 / slidesToShow)}%)`">
                <template x-for="(partner, index) in partners" :key="index">
                    <div class="flex-shrink-0 py-4 px-2" :class="slideWidth">
                        <div
                            class="partner-logo-badge h-32 w-32 md:h-36 md:w-36 mx-auto p-4 flex items-center justify-center  transition-all duration-300 hover:-translate-y-1 hover:scale-105">
                            <img :src="partner.logo" :alt="partner.name"
                                class="max-h-full max-w-full object-contain transition-transform duration-300"
                                :class="partner.extraClass || ''">
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- Dots Navigation -->
        <div class="flex justify-center mt-8 space-x-2">
            <template x-for="(dot, index) in Array(totalSlides)" :key="index">
                <button @click="goToSlide(index)" :class="currentSlide === index ? 'bg-[#ca558a]' : 'bg-gray-300'"
                    class="w-2 h-2 rounded-full transition-colors duration-300"></button>
            </template>
        </div>
    </div>
</section>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('partnersCarousel', () => ({
            currentSlide: 0,
            slidesToShow: 5,
            autoplayInterval: null,
            partners: Array(7).fill({
                name: 'Mandiri Inhealth',
                logo: '{{ asset('partners-logo/bpjs.png') }}',
            }),

            get totalSlides() {
            return Math.ceil(this.partners.length / this.slidesToShow);
        },

            get slideWidth() {
            return `w-1/${this.slidesToShow}`;
        },

            init() {
            this.updateSlidesToShow();
            this.startAutoplay();

            window.addEventListener('resize', () => {
                this.updateSlidesToShow();
            });
        },

            updateSlidesToShow() {
            if(window.innerWidth < 640) {
            this.slidesToShow = 2;
        } else if (window.innerWidth < 768) {
            this.slidesToShow = 2;
        } else if (window.innerWidth < 1024) {
            this.slidesToShow = 3;
        } else if (window.innerWidth < 1280) {
            this.slidesToShow = 4;
        } else {
            this.slidesToShow = 5;
        }
    },

        nextSlide() {
        this.currentSlide = (this.currentSlide + 1) % this.totalSlides;
    },

        prevSlide() {
        this.currentSlide = this.currentSlide === 0 ? this.totalSlides - 1 : this.currentSlide - 1;
    },

        goToSlide(index) {
        this.currentSlide = index;
        this.stopAutoplay();
        this.startAutoplay();
    },

        startAutoplay() {
        this.autoplayInterval = setInterval(() => {
            this.nextSlide();
        }, 3000);
    },

        stopAutoplay() {
        if(this.autoplayInterval) {
        clearInterval(this.autoplayInterval);
    }
        }
    }));
});
</script>