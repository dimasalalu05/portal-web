{{-- Meta: Date and Reading Time For Each News Article --}}
@props(['post', 'showName' => false])

<div {{ $attributes->merge(['class' => 'text-[#6B706D] text-xs']) }}>
    @if ($showName)
        {{ $post->name }} &bull;
    @endif
    {{ $post->created_at->format('d M Y') }} &bull; {{ $post->reading_time }} menit baca
</div>
