{{-- Category For Each News Article --}}
@props(['category', 'showCategory' => false])

<div class="mt-2">
    <a href="{{ route('category.show', $category->slug) }}"
        {{ $attributes->merge(['class' => 'text-[#C52E2B] text-xs font-bold uppercase  tracking-wide hover:underline hover:text-red-600 hover:border-red-300 ']) }}>
        @if ($showCategory)
            {{ $category->name }}
        @endif
    </a>
</div>
