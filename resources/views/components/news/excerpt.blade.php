{{-- Excerpt For Each News Articel --}}
@props(['post'])

<p {{ $attributes->merge(['class' => 'text-[#6B706D] text-sm font-semibold mb-3']) }}>
    {{ Str::limit($post->content, 150) }}
</p>
