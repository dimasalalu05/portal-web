{{-- Title For Each News Article --}}
@props(['title'])

<a href="{{ route('news.show', $category->slug) }}" {{ $attributes->merge(['class' => 'text-xs font-bold ']) }}></a>
