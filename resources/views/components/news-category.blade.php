{{-- Category For Each News Article --}}
@props(['category'])

<a href="{{ route('category.show', $category->slug) }}"
    {{ $attributes->merge(['class' => 'text-[#C52E2B] text-xs font-bold uppercase tracking']) }}>
    {{ $category->name }}
</a>
