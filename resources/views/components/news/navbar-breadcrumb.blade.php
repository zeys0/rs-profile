@props(['postTitle' => null])

<nav aria-label="Breadcrumb" class="mb-12 border-b border-gray-200 pb-6">
    <ol class="flex items-center space-x-3 text-sm font-medium">
        <li>
            <a href="{{ route('home') }}" class="group">
                <span class="text-gray-600 transition-colors group-hover:text-pink-600">Home</span>
            </a>
        </li>
        <li>
            <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
        </li>
        <li>
            @if ($postTitle)
                <a href="{{ route('news.blog') }}" class="group">
                    <span class="text-gray-600 transition-colors group-hover:text-pink-600">Berita</span>
                </a>
            @else
                <span class="font-semibold text-pink-600" aria-current="page">Berita</span>
            @endif
        </li>

        @if ($postTitle)
            <li>
                <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
            </li>
            <li>
                <span class="font-semibold text-pink-600 truncate max-w-xs md:max-w-md" aria-current="page">
                    {{ $postTitle }}
                </span>
            </li>
        @endif
    </ol>
</nav>