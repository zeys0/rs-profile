@props(['posts'])

<section class="py-4 sm:py-4 lg:py-6">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
       
        <x-news.navbar-breadcrumb />
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 items-stretch">
            @forelse ($posts as $post)
                <div class="group bg-white rounded-xl shadow-md transition-all duration-300 hover:shadow-xl hover:-translate-y-1 flex flex-col">
                    <div class="p-6 flex flex-col flex-grow">
                        <div class="overflow-hidden rounded-xl mb-4">
                            <a href="{{ route('news.show', $post->slug) }}" class="block">
                                <img src="{{ $post->image ? asset('storage/' . $post->image) : 'https://placehold.co/600x400/e2e8f0/334155?text=RSIGM' }}" 
                                     alt="Gambar untuk {{ $post->title }}" 
                                     class="w-full h-48 object-cover transition-transform duration-300 group-hover:scale-105">
                            </a>
                        </div>
                        <div class="flex-grow">
                            <p class="text-xs text-gray-500 mb-2">{{ $post->created_at->format('d F Y') }}</p>
                            <h3 class="font-semibold text-gray-800 mb-4 leading-relaxed">
                                <a href="{{ route('news.show', $post->slug) }}" class="hover:text-pink-600 transition-colors">
                                    {{ $post->title }}
                                </a>
                            </h3>
                        </div>
                        <a href="{{ route('news.show', $post->slug) }}" class="inline-flex items-center justify-center w-full bg-accent text-white text-center font-semibold py-2.5 rounded-full mt-4">
                            Selengkapnya
                        </a>
                    </div>
                </div>
            @empty
                <div class="sm:col-span-2 lg:col-span-3 text-center py-12">
                    <p class="text-gray-500">Belum ada berita atau artikel yang dipublikasikan.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-12">
            {{ $posts->links() }}
        </div>
    </div>
</section>