@props(['post'])

<article>

    {{-- Imaga Large --}}
    <a href="{{ route('news.show', $post->slug) }}">
        <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="">
    </a>

    {{-- Category --}}
    <div>
        <x-news-category :categort="$post->category" />
    </div>

    {{-- Title --}}
    <div>
        <x-news-title :title="$post->title" class="text-2xl" />
    </div>


</article>
