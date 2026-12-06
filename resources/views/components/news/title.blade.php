{{-- Title For Each News Article --}}
@props(['post', 'size' => 'md'])

@php
    $sizes = [
        'sm' => 'text-sm',
        'md' => 'text-xl',
        'lg' => 'text-2xl',
        'xl' => 'text-3xl',
        'xxl' => 'text-5xl',
    ];

    $fontSize = $sizes[$size] ?? $sizes['md'];
@endphp

<div class="mb-3">
    <a href="{{ route('news.show', $post->slug) }}" {{ $attributes->merge(['class' => 'font-bold ' . $fontSize]) }}>
        {{ $post->title }}
    </a>
</div>
