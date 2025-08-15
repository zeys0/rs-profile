 <!-- RSUI TERKINI Section -->
@props(['videos'])

<section class="py-16 lg:py-24 bg-[#fef6f9]">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto">
            <h2 class="text-3xl font-bold uppercase">RSIGM Terkini</h2>
            <div class="w-20 h-1 bg-accent mx-auto mt-4"></div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-12">
            
            @forelse($videos as $video)
            <div class="aspect-video rounded-lg overflow-hidden shadow-lg">
                <iframe class="w-full h-full" 
                        src="{{ $video->embed_url }}" 
                        title="{{ $video->title }}" 
                        frameborder="0" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                        allowfullscreen>
                </iframe>
            </div>
            @empty
            <div class="md:col-span-2 text-center py-12">
                <p class="text-gray-500">Belum ada video yang dipublikasikan.</p>
            </div>
            @endforelse

        </div>
        
        <div class="text-center mt-12">
            <a href="https://www.youtube.com" target="_blank" class="bg-accent text-white font-bold py-3 px-8 rounded-full hover:bg-pink-700 transition-colors duration-300">
                SELENGKAPNYA <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
</section>