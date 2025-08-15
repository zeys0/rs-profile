@props(['posts'])

<section class="py-16 lg:py-24 bg-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto">
            <h2 class="text-3xl font-bold uppercase">Berita Terbaru</h2>
            <div class="w-20 h-1 bg-accent mx-auto mt-4 mb-12"></div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            @forelse($posts as $post)
            <div class="bg-white rounded-lg overflow-hidden group shadow-md transition-shadow hover:shadow-xl">
                <div class="overflow-hidden">
                    <a href="{{ route('news.show', $post->slug) }}">
                        <img class="w-full h-56 object-cover transition-transform duration-500 group-hover:scale-105"
                             src="{{ $post->image ? asset('storage/' . $post->image) : asset('error-img/img.jpg') }}"
                             onerror="this.onerror=null; this.src='{{ asset('error-img/img.jpg') }}';"
                             alt="Gambar untuk {{ $post->title }}">
                    </a>
                </div>
                <div class="p-6">
                    <p class="text-sm text-gray-500 mb-2">{{ $post->created_at->format('d F Y') }}</p>
                    <h3 class="font-bold text-lg mb-2 hover:text-accent transition-colors">
                        <a href="{{ route('news.show', $post->slug) }}">{{ $post->title }}</a>
                    </h3>
                </div>
            </div>
            @empty
            <div class="md:col-span-2 lg:col-span-3 text-center py-12">
                <p class="text-gray-500">Belum ada berita yang dipublikasikan.</p>
            </div>
            @endforelse

        </div>

        <div class="text-center mt-12">
            <a href="{{ route('news.blog') }}" class="bg-accent text-white font-bold py-3 px-8 rounded-full hover:bg-pink-700 transition-colors duration-300">
                SELENGKAPNYA <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
</section>