@props(['post', 'titleSize' => 'md', 'showCategory' => false])

<article>
    {{-- Category --}}
    <x-news.category :category="$post->category" :showCategory="$showCategory" />

    {{-- Title --}}
    <x-news.title :post="$post" :size="$titleSize" />

    {{-- Meta: Date and Time Reading --}}
    <x-news.meta :post="$post" :showName="false" />
</article>
