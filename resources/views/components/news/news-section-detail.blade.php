@props(['post', 'latestPosts'])

<section class="py-4 sm:py-4 lg:py-6 bg-gray-50 text-gray-800">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
    <x-news.navbar-breadcrumb :postTitle="$post->title"/>
        <div class="grid grid-cols-1 lg:grid-cols-3 lg:gap-12">
            <main class="lg:col-span-2">
                <article>
                    <a href="#" class="block w-full overflow-hidden rounded-lg shadow-md mb-8 group">
                        <img src="{{ $post->image ? asset('storage/' . $post->image) : 'https://placehold.co/800x500/d1d5db/374151?text=Gambar' }}" 
                             alt="Gambar untuk {{ $post->title }}" 
                             class="w-full h-auto object-cover transition-transform duration-300 group-hover:scale-105">
                    </a>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 mb-6 leading-tight">
                        {{ $post->title }}
                    </h1>
                    
                    <div class="prose max-w-none text-gray-700 leading-relaxed">
                        {!! nl2br(e($post->body)) !!}
                    </div>
                </article>
            </main>

            <aside class="lg:col-span-1 mt-12 lg:mt-0">
                <div class="sticky top-8 p-6 bg-white rounded-lg shadow-sm border border-gray-200">
                    <h2 class="text-xl font-bold text-gray-900 mb-6 pb-4 border-b border-gray-200">
                        Berita terbaru
                    </h2>
                    <div class="space-y-5">
                        @foreach ($latestPosts as $latestPost)
                            <a href="{{ route('news.show', $latestPost->slug) }}" class="group flex items-center gap-4">
                                <div class="flex-shrink-0 w-16 h-16 lg:w-20 lg:h-20 overflow-hidden rounded-md">
                                    <img src="{{ $latestPost->image ? asset('storage/' . $latestPost->image) : 'https://placehold.co/100x100' }}" 
                                         alt="Gambar thumbnail untuk {{ $latestPost->title }}" 
                                         class="w-full h-full object-cover">
                                </div>
                                <h3 class="font-semibold text-sm lg:text-base text-gray-800 group-hover:text-accent transition-colors">
                                    {{ Str::limit($latestPost->title, 55) }}
                                </h3>
                            </a>
                        @endforeach
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>