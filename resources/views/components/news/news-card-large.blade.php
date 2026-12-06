@props(['post', 'titleSize' => 'md', 'showName' => false, 'showCategory' => false, 'showExcerpt' => false])

<article>

    {{-- Imaga Large --}}
    <a href="{{ route('news.show', $post->slug) }}">
        <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="">
    </a>

    {{-- Category --}}
    <x-news.category :category="$post->category" :showCategory="$showCategory" />

    {{-- Title --}}
    <x-news.title :post="$post" :size="$titleSize" />

    {{-- Excerpt --}}
    @if ($showExcerpt)
        <x-news.excerpt :post="$post" />
    @endif

    {{-- Meta: Date and Time Reading --}}
    <x-news.meta :post="$post" :showName="$showName" />
</article>
