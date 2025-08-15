@props(['heroes'])

<div x-data="{
        banners: {{ Js::from($heroes) }},
        currentIndex: 0,
        interval: null,
        startAutoSlide() {
            this.interval = setInterval(() => {
                this.nextSlide();
            }, 5000); // Durasi auto slide bisa diatur di sini
        },
        nextSlide() {
            this.currentIndex = (this.currentIndex + 1) % this.banners.length;
        },
        prevSlide() {
            this.currentIndex = (this.currentIndex - 1 + this.banners.length) % this.banners.length;
        }
    }"
    x-init="startAutoSlide()"
    class="bg-gray-200"
>
    <div class="w-full relative">
        <div class="md:hidden h-[200px] overflow-hidden flex items-center justify-center relative">
            
            <button @click="prevSlide()" class="absolute left-2 top-1/2 transform -translate-y-1/2 bg-black/20 text-white p-2 rounded-full z-20 opacity-50 hover:opacity-100">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" /></svg>
            </button>
            <button @click="nextSlide()" class="absolute right-2 top-1/2 transform -translate-y-1/2 bg-black/20 text-white p-2 rounded-full z-20 opacity-50 hover:opacity-100">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
            </button>
            <template x-for="(banner, index) in banners" :key="banner.id">
                <div x-show="currentIndex === index"
                     x-transition:enter="transition-opacity ease-in-out duration-700"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition-opacity ease-in-out duration-700 absolute"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="absolute inset-0">
                    
                    <img :src="banner.url" :alt="banner.alt" class="w-full h-full object-cover">
                    <div class="absolute inset-0 flex flex-col items-center justify-center text-center p-4">
                       
                    </div>
                </div>
            </template>
        </div>

        <div class="hidden md:block h-[500px] overflow-hidden relative">
            
            <button @click="prevSlide()" class="absolute left-4 top-1/2 transform -translate-y-1/2 bg-black/20 text-white p-2 rounded-full z-20 opacity-50 hover:opacity-100 transition-opacity">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" /></svg>
            </button>
            <button @click="nextSlide()" class="absolute right-4 top-1/2 transform -translate-y-1/2 bg-black/20 text-white p-2 rounded-full z-20 opacity-50 hover:opacity-100 transition-opacity">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
            </button>
            <template x-for="(banner, index) in banners" :key="banner.id">
                <div x-show="currentIndex === index"
                     x-transition:enter="transition-opacity ease-in-out duration-700"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition-opacity ease-in-out duration-700 absolute"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="absolute inset-0">
                    
                    <img :src="banner.url" :alt="banner.alt" class="w-full h-full object-cover">
                    <div class="absolute inset-0flex flex-col items-center justify-center text-center p-4">
                        
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>