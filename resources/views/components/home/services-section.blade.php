<section x-data="featuredServices" class="py-16 lg:py-24">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="text-center max-w-3xl mx-auto">
            <h2 class="text-3xl font-bold uppercase text-gray-800">Layanan Unggulan</h2>
            <div class="w-20 h-1 bg-[#ca558a] mx-auto mt-4 mb-12"></div>
        </div>
        
        <!-- Services Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            <template x-for="(service, index) in services" :key="index">
                <!-- Grid Item Container -->
                <div class="flex flex-col h-full" x-show="index < visibleCount || showAll" x-transition>
                    <!-- Service Card -->
                    <div class="service-card group bg-white rounded-lg overflow-hidden shadow-md flex flex-col flex-grow border-8 border-transparent hover:border-[#E485B0] hover:shadow-xl">
                        <div class="overflow-hidden">
                            <!-- Image source is now dynamically constructed using the loop index and Laravel's asset helper -->
                            <img class="w-full h-48 object-cover" 
                                 :src="`{{ asset('offer-post/') }}/${index + 1}.png`" 
                                 :alt="service.title"
                                onerror="this.onerror=null;this.src=&quot;{{ asset('error-img/img.jpg') }}&quot;">
                        </div>
                        
                        <!-- Content Area -->
                        <div class="p-6 flex-grow flex flex-col transition-colors duration-300 group-hover:bg-[#E485B0]">
                            <h3 class="font-bold text-lg mb-2 text-gray-900 transition-colors duration-300 group-hover:text-white" x-text="service.title"></h3>
                            <p class="text-gray-600 text-sm flex-grow transition-colors duration-300 group-hover:text-white" x-text="service.description"></p>
                        </div>
                    </div>
                </div>
            </template>
        </div>
        
        <!-- "See More" Button -->
        <div class="text-center mt-12" x-show="!showAll && services.length > visibleCount">
            <button @click="showAll = true" class="bg-[#ca558a] text-white font-bold py-3 px-8 rounded-full hover:bg-[#C76C96] transition-colors duration-300 shadow-lg hover:shadow-xl">
                SELENGKAPNYA
            </button>
        </div>
    </div>
</section>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('featuredServices', () => ({
        showAll: false,
        visibleCount: 3, // Initially show 4 services
        services: [
            {
                title: 'Dokter Gigi Umum',
                description: 'Dokter gigi umum menangani perawatan dasar gigi seperti tambal, cabut, pembersihan karang gigi, dan edukasi kesehatan mulut.',
            },
            {
                title: 'Bedah Mulut',
                description: 'Dokter gigi spesialis bedah mulut menangani operasi gigi bungsu, tumor mulut, pencabutan kompleks, implan, dan kelainan rahang.',
            },
            {
                title: 'Kedokteran Gigi Anak',
                description: 'Dokter gigi anak menangani perawatan gigi anak, seperti tambal, cabut, pencegahan karies, perawatan gigi sulung, dan edukasi.',
            },
            {
                title: 'Radiologi Kedokteran Gigi',
                description: 'Dokter gigi spesialis radiologi gigi menganalisis gambar rontgen mulut dan mendeteksi kelainan jaringan keras-lunak untuk diagnosis penyakit.',
            },
            {
                title: 'Ortodonti (Kawat Gigi)',
                description: 'Spesialis merapikan gigi dan memperbaiki posisi rahang dengan behel atau aligner untuk senyum yang lebih baik dan fungsi kunyah optimal.',
            },
            {
                title: 'Prostodonsia (Gigi Tiruan)',
                description: 'Membuat dan memasang gigi tiruan, mahkota (crown), dan jembatan (bridge) untuk menggantikan gigi yang hilang dan mengembalikan fungsi.',
            }
        ],
    }));
});
</script>