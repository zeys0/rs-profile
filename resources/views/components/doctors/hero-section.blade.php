<div x-data="{
        banners: [
            { id: 1, url: '{{ asset('hero-img/doctor-banner.png') }}', alt: 'Main Banner' }
        ]
    }"
>
    <div class="w-full relative">
        <div class="md:hidden h-[200px] overflow-hidden flex items-center justify-center relative">
            <div class="absolute inset-0">
                <img :src="banners[0].url" 
                     :alt="banners[0].alt" 
                     class="w-full h-full object-cover">
            </div>
        </div>

        <div class="hidden md:block h-[500px] overflow-hidden relative">
            <div class="absolute inset-0">
                <img :src="banners[0].url" 
                     :alt="banners[0].alt"
                     onerror="this.onerror=null;this.src='{{ asset('error-img/img.jpg') }}'"
                     class="w-full h-full object-cover">
            </div>
        </div>
    </div>
</div>

<x-ui.doctor-search :specialties="$specialties" :doctors="$doctors"/>