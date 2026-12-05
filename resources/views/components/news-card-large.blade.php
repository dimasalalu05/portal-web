@props(['post'])

<article>

    {{-- Imaga Large --}}
    <a href="{{ route('news.show', $post->slug) }}">
        <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="">
    </a>

    {{-- Category --}}
    <div>
        <x-category-badge :categort="$post->category" />
    </div>
</article>
